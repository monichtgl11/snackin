<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(private EmailVerificationService $emailVerification)
    {
    }

    public function loginForm() { return view('auth.login'); }
    public function registerForm() { return view('auth.register'); }

    public function verificationNotice(Request $r)
    {
        $email = $r->query('email', session('verification_email'));

        // Fallback mode lokal: tampilkan link verifikasi langsung di halaman ini.
        // Berguna saat SMTP belum aktif, email masuk spam, atau untuk testing cepat.
        $devVerificationUrl = null;
        if (app()->environment('local') && $email) {
            $pending = User::where('email', $email)->whereNull('email_verified_at')->first();
            if ($pending) {
                $devVerificationUrl = URL::temporarySignedRoute(
                    'verification.verify',
                    now()->addHours(24),
                    ['user' => $pending->id]
                );
            }
        }

        return view('auth.verify-email', [
            'email' => $email,
            'devVerificationUrl' => $devVerificationUrl,
        ]);
    }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $user = User::where('email', $cred['email'])->first();

        if (! $user || ! Hash::check($cred['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        if (! $user->email_verified_at) {
            return redirect()->route('verification.notice', ['email' => $user->email])
                ->withErrors(['email' => 'Email kamu belum terverifikasi. Buka Gmail dan klik link verifikasi dari Snackin.']);
        }

        if (! $user->is_active) {
            $message = $user->role === 'seller'
                ? 'Akun penjual kamu masih menunggu persetujuan admin. Kami akan mengabari setelah toko disetujui.'
                : 'Akun kamu sedang nonaktif. Hubungi admin Snackin untuk bantuan.';

            return back()->withErrors(['email' => $message])->onlyInput('email');
        }

        Auth::login($user, $r->boolean('remember'));
        $r->session()->regenerate();

        return redirect()->intended($this->home($user));
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:customer,seller',
            'store_name' => 'required_if:role,seller|nullable|string|max:100',
        ]);

        $user = DB::transaction(function () use ($d) {
            $user = User::create([
                'name' => $d['name'],
                'email' => $d['email'],
                'phone' => $d['phone'] ?? null,
                'password' => $d['password'],
                'role' => $d['role'],
                'is_active' => false,
            ]);

            if ($d['role'] === 'seller') {
                Store::create([
                    'user_id' => $user->id,
                    'name' => $d['store_name'],
                    'slug' => Str::slug($d['store_name']) . '-' . Str::lower(Str::random(4)),
                    'status' => 'pending',
                ]);
            }

            return $user;
        });

        $sent = $this->sendVerificationSafely($user);

        return redirect()
            ->route('verification.notice', ['email' => $user->email])
            ->with('verification_email', $user->email)
            ->with('ok', $sent
                ? 'Akun dibuat. Kami sudah mengirim link verifikasi ke ' . $user->email . '. Cek inbox atau folder spam Gmail.'
                : 'Akun dibuat, tetapi email verifikasi gagal dikirim. Klik kirim ulang di halaman ini.');
    }

    public function resendVerification(Request $r)
    {
        $d = $r->validate(['email' => 'required|email']);
        $user = User::where('email', $d['email'])->first();

        if ($user && ! $user->email_verified_at) {
            try {
                $this->emailVerification->sendVerificationLink($user);
            } catch (\Throwable $e) {
                report($e);

                return back()
                    ->with('verification_email', $d['email'])
                    ->withErrors(['email' => 'Gagal mengirim email verifikasi. Coba lagi beberapa saat.'])
                    ->onlyInput('email');
            }
        }

        return back()
            ->with('verification_email', $d['email'])
            ->with('ok', 'Kalau email terdaftar dan belum terverifikasi, link baru sudah kami kirim. Cek inbox atau folder spam Gmail.');
    }

    public function verifyEmail(Request $r, User $user)
    {
        // Link baru ditandatangani relatif (tanpa host) supaya bisa dibuka dari HP/perangkat lain.
        // Link lama yang ditandatangani absolut tetap diterima.
        abort_unless(
            URL::hasValidSignature($r, false) || $r->hasValidSignature(),
            403,
            'Link verifikasi tidak valid atau sudah kedaluwarsa.'
        );

        if ($user->email_verified_at) {
            return redirect()->route('login')->with('ok', 'Email sudah terverifikasi. Silakan masuk.');
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        if ($user->role === 'seller') {
            $store = $user->store;

            if ($store && $store->status === 'approved') {
                $user->forceFill(['is_active' => true])->save();
                notify_user($user->id, 'Akun penjual aktif',
                    'Email dan toko kamu sudah terverifikasi. Selamat berjualan di Snackin.',
                    'store', route('seller.dashboard'));
            } else {
                if ($store) {
                    notify_role('admin', 'Pendaftaran seller baru',
                        'Toko "' . $store->name . '" oleh ' . $user->name . ' sudah memverifikasi email dan menunggu persetujuan admin.',
                        'store', route('admin.dashboard'));
                }

                notify_user($user->id, 'Email terverifikasi',
                    'Email kamu sudah terverifikasi. Toko "' . ($store->name ?? 'kamu') . '" masih menunggu persetujuan admin sebelum bisa dipakai.',
                    'store', route('home'));
            }
        } else {
            $user->forceFill(['is_active' => true])->save();
            notify_user($user->id, 'Email terverifikasi',
                'Akun Snackin kamu sudah aktif. Selamat berbelanja!', 'user', route('home'));
        }

        return redirect()->route('login')->with('ok', 'Email berhasil diverifikasi. Silakan masuk.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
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

    private function home(User $u): string
    {
        return match ($u->role) {
            'admin' => route('admin.dashboard'),
            'seller' => route('seller.dashboard'),
            default => route('home'),
        };
    }
}
