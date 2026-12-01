<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\EmailVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(private EmailVerificationService $emailVerification)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'orders' => $user->orders()->count(),
            'active' => $user->orders()->whereIn('status', ['paid', 'processing', 'shipped'])->count(),
            'completed' => $user->orders()->where('status', 'completed')->count(),
            'reviews' => Review::where('user_id', $user->id)->count(),
        ];

        return view('profile.index', [
            'user' => $user,
            'stats' => $stats,
            'recentOrders' => $user->orders()->with(['store', 'items'])->latest()->take(3)->get(),
            'addresses' => $user->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $emailChanged = strcasecmp($data['email'], $user->email) !== 0;

        if ($emailChanged) {
            $user->forceFill([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'email_verified_at' => null,
            ])->save();

            $sent = $this->sendVerificationSafely($user);

            return back()->with('ok', $sent
                ? 'Profil diperbarui. Kami mengirim link verifikasi ke alamat email baru. Verifikasi diperlukan saat masuk berikutnya.'
                : 'Profil diperbarui, tetapi email verifikasi gagal dikirim. Buka halaman verifikasi untuk mengirim ulang.');
        }

        $user->update($data);

        return back()->with('ok', 'Profil berhasil diperbarui.');
    }

    public function sendPasswordOtp(Request $request)
    {
        $user = $request->user();
        $cooldownKey = 'password_otp_cooldown:' . $user->id;

        if (Cache::has($cooldownKey)) {
            return back()->withErrors(['otp' => 'Tunggu sekitar satu menit sebelum meminta kode baru.']);
        }

        $code = (string) random_int(100000, 999999);

        Cache::put('password_otp:' . $user->id, $code, now()->addMinutes(10));
        Cache::put($cooldownKey, true, now()->addMinute());

        try {
            $this->emailVerification->sendPasswordOtp($user, $code);
        } catch (\Throwable $e) {
            Cache::forget('password_otp:' . $user->id);
            Cache::forget($cooldownKey);
            report($e);

            return back()->withErrors(['otp' => 'Gagal mengirim kode ke email. Coba lagi beberapa saat.']);
        }

        return back()->with('ok', 'Kode verifikasi sudah dikirim ke ' . $user->email . '. Kode berlaku 10 menit.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan kode verifikasi yang dikirim ke email kamu.',
            'otp.digits' => 'Kode verifikasi harus 6 digit.',
        ]);

        $otpKey = 'password_otp:' . $request->user()->id;
        $expected = Cache::get($otpKey);

        if (! $expected || ! hash_equals((string) $expected, (string) $data['otp'])) {
            return back()->withErrors(['otp' => 'Kode verifikasi salah atau sudah kedaluwarsa. Minta kode baru lewat email.']);
        }

        Cache::forget($otpKey);
        Cache::forget('password_otp_cooldown:' . $request->user()->id);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('ok', 'Password berhasil diperbarui.');
    }

    public function storeAddress(Request $request)
    {
        $user = $request->user();
        $data = $this->validatedAddress($request);
        $makeDefault = $user->addresses()->count() === 0 || $request->boolean('is_default');

        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create($data + ['is_default' => $makeDefault]);

        return back()->with('ok', 'Alamat berhasil ditambahkan.');
    }

    public function updateAddress(Request $request, UserAddress $address)
    {
        $this->ownsAddress($request, $address);

        $data = $this->validatedAddress($request);

        if ($request->boolean('is_default')) {
            $request->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            $data['is_default'] = true;
        }

        $address->update($data);

        return back()->with('ok', 'Alamat berhasil diperbarui.');
    }

    public function defaultAddress(Request $request, UserAddress $address)
    {
        $this->ownsAddress($request, $address);

        $request->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('ok', 'Alamat utama berhasil diubah.');
    }

    public function destroyAddress(Request $request, UserAddress $address)
    {
        $this->ownsAddress($request, $address);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $request->user()->addresses()->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('ok', 'Alamat berhasil dihapus.');
    }

    private function validatedAddress(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:30'],
            'recipient' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
        ]);
    }

    private function ownsAddress(Request $request, UserAddress $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 403);
    }

    private function sendVerificationSafely(User $user): bool
    {
        try {
            $this->emailVerification->sendVerificationLink($user);
            return true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }
}
