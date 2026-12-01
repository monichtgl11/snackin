<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function edit(Request $r)
    {
        $store = $r->user()->store;
        abort_unless($store, 404, 'Toko tidak ditemukan.');

        return view('seller.store.edit', ['store' => $store]);
    }

    public function update(Request $r)
    {
        $store = $r->user()->store;
        abort_unless($store, 404, 'Toko tidak ditemukan.');

        $d = $r->validate([
            'name' => 'required|string|max:150',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:300',
            'description' => 'nullable|string|max:2000',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($r->hasFile('logo')) {
            if ($store->logo) Storage::disk('public')->delete($store->logo);
            $d['logo'] = $r->file('logo')->store('stores/logo', 'public');
        }

        if ($r->hasFile('banner')) {
            if ($store->banner) Storage::disk('public')->delete($store->banner);
            $d['banner'] = $r->file('banner')->store('stores/banner', 'public');
        }

        $store->update($d);

        return redirect()->route('seller.store.edit')
            ->with('ok', 'Data toko "' . $store->name . '" berhasil diperbarui.');
    }
}
