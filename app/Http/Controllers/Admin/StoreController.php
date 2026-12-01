<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Store, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreController extends Controller
{
    private function data(?Store $store = null): array
    {
        return [
            'stores' => Store::with('user')->latest()->get(),
            'sellers' => User::where('role', 'seller')->whereDoesntHave('store')->orderBy('name')->get(),
            'editing' => $store,
        ];
    }

    public function index()
    {
        return view('admin.stores.index', $this->data());
    }

    public function create()
    {
        return redirect()->route('admin.stores.index', '#form');
    }

    public function show(Store $store)
    {
        return view('admin.stores.show', ['store' => $store->load('user')]);
    }

    public function edit(Store $store)
    {
        return view('admin.stores.index', $this->data($store));
    }

    public function store(Request $r)
    {
        $d = $this->validateStore($r, true, null);

        $owner = $this->resolveOwner($d);

        $logo = $r->hasFile('logo') ? $r->file('logo')->store('stores/logo', 'public') : null;
        $banner = $r->hasFile('banner') ? $r->file('banner')->store('stores/banner', 'public') : null;

        $store = Store::create([
            'user_id' => $owner->id,
            'name' => $d['name'],
            'slug' => $this->uniqueSlug(($d['slug'] ?? null) ?: Str::slug($d['name'])),
            'description' => ($d['description'] ?? null) ?: null,
            'city' => ($d['city'] ?? null) ?: null,
            'address' => ($d['address'] ?? null) ?: null,
            'status' => $d['status'],
            'is_official' => $d['status'] === 'approved' && ! empty($d['is_official']),
            'logo' => $logo,
            'banner' => $banner,
        ]);

        $this->syncOwner($store);

        return redirect()->route('admin.stores.edit', $store)
            ->with('ok', 'Toko "' . $store->name . '" berhasil ditambahkan.');
    }

    public function update(Request $r, Store $store)
    {
        $d = $this->validateStore($r, false, $store);

        $store->update([
            'name' => $d['name'],
            'slug' => $this->uniqueSlug(($d['slug'] ?? null) ?: $store->slug, $store->id),
            'description' => ($d['description'] ?? null) ?: null,
            'city' => ($d['city'] ?? null) ?: null,
            'address' => ($d['address'] ?? null) ?: null,
            'status' => $d['status'],
            'is_official' => $d['status'] === 'approved' && ! empty($d['is_official']),
            'logo' => $this->replaceFile($r, 'logo', 'stores/logo', $store->logo),
            'banner' => $this->replaceFile($r, 'banner', 'stores/banner', $store->banner),
        ]);

        $this->syncOwner($store);

        return redirect()->route('admin.stores.edit', $store)
            ->with('ok', 'Toko "' . $store->name . '" berhasil diperbarui.');
    }

    public function destroy(Store $store)
    {
        $name = $store->name;

        if ($store->logo) Storage::disk('public')->delete($store->logo);
        if ($store->banner) Storage::disk('public')->delete($store->banner);

        $store->user?->update(['is_active' => false]);
        $store->delete();

        return redirect()->route('admin.stores.index')
            ->with('ok', 'Toko "' . $name . '" berhasil dihapus.');
    }

    private function validateStore(Request $r, bool $creating, ?Store $store): array
    {
        $slugRule = Rule::unique('stores', 'slug');
        if ($store) $slugRule->ignore($store->id);

        $rules = [
            'name' => 'required|string|max:150',
            'slug' => [
                'nullable', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                $slugRule,
            ],
            'description' => 'nullable|string|max:2000',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:300',
            'status' => 'required|in:pending,approved,rejected',
            'is_official' => 'nullable|boolean',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];

        if ($creating) {
            $rules += [
                'owner_mode' => 'required|in:existing,new',
                'user_id' => 'required_if:owner_mode,existing|exists:users,id',
                'owner_name' => 'required_if:owner_mode,new|string|max:100',
                'owner_email' => [
                    'required_if:owner_mode,new', 'email', 'max:150',
                    Rule::unique('users', 'email'),
                ],
                'owner_password' => 'nullable|string|min:6',
            ];
        }

        return $r->validate($rules);
    }

    private function resolveOwner(array $d): User
    {
        if ($d['owner_mode'] === 'new') {
            $user = User::create([
                'name' => $d['owner_name'],
                'email' => $d['owner_email'],
                'password' => Hash::make(($d['owner_password'] ?? null) ?: 'password'),
                'role' => 'seller',
                'is_active' => $d['status'] === 'approved',
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            return $user;
        }

        $user = User::findOrFail($d['user_id']);
        if ($user->role !== 'seller' || $user->store) {
            throw ValidationException::withMessages([
                'user_id' => 'Pilih akun penjual yang belum memiliki toko.',
            ]);
        }

        return $user;
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug) ?: 'toko';
        $slug = $base;
        $i = 2;

        while (Store::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . Str::lower(Str::random(4));
            if ($i++ > 20) break;
        }

        return $slug;
    }

    private function replaceFile(Request $r, string $field, string $dir, ?string $old): ?string
    {
        if (! $r->hasFile($field)) return $old;
        if ($old) Storage::disk('public')->delete($old);

        return $r->file($field)->store($dir, 'public');
    }

    private function syncOwner(Store $store): void
    {
        $store->user?->update(['is_active' => $store->status === 'approved']);
    }
}
