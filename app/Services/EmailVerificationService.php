<?php

namespace App\Services;

use App\Mail\PasswordOtpMail;
use App\Mail\VerifyEmailMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class EmailVerificationService
{
    /** Kirim link verifikasi email bertanda tangan (berlaku 24 jam). */
    public function sendVerificationLink(User $user): void
    {
        // Tanda tangan dibuat dari path saja (bukan host) agar link tetap valid
        // saat dibuka dari perangkat lain, misalnya host 127.0.0.1 diganti IP LAN/tunnel.
        $relativeUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(24),
            ['user' => $user->id],
            false
        );

        $url = URL::to($relativeUrl);

        if (app()->environment('local')) {
            Log::info('Link verifikasi email untuk ' . $user->email . ': ' . $url);
        }

        Mail::to($user->email)->send(new VerifyEmailMail($user, $url));
    }

    /** Kirim kode OTP 6 digit untuk konfirmasi ganti password. */
    public function sendPasswordOtp(User $user, string $code): void
    {
        if (app()->environment('local')) {
            Log::info('Kode OTP ganti password untuk ' . $user->email . ': ' . $code);
        }

        Mail::to($user->email)->send(new PasswordOtpMail($user, $code));
    }
}
