<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Verifikasi email Snackin</title></head>
<body style="margin:0;padding:0;background:#f7f3ea;font-family:Arial,Helvetica,sans-serif;color:#1f2933;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ea;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:20px;padding:32px;border:1px solid #eadfce;">
          <tr>
            <td>
              <div style="font-size:20px;font-weight:800;color:#14532d;">Snackin</div>
              <h1 style="margin:20px 0 8px;font-size:22px;color:#14532d;">Verifikasi email kamu</h1>
              <p style="margin:0 0 16px;font-size:14px;line-height:1.6;color:#52606d;">Halo {{ $userName }},</p>
              <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#52606d;">Terima kasih sudah mendaftar di Snackin. Klik tombol di bawah untuk memverifikasi alamat email kamu.</p>
              <p style="margin:0 0 24px;">
                <a href="{{ $verificationUrl }}" style="display:inline-block;background:#16a34a;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:13px 22px;border-radius:12px;">Verifikasi email</a>
              </p>
              <p style="margin:0 0 8px;font-size:12px;line-height:1.6;color:#7b8794;">Link berlaku selama {{ $expiresIn }}. Kalau tombol tidak berfungsi, salin tautan ini ke browser:</p>
              <p style="margin:0 0 20px;font-size:12px;line-height:1.6;word-break:break-all;color:#16a34a;">{{ $verificationUrl }}</p>
              <p style="margin:0;font-size:12px;line-height:1.6;color:#7b8794;">Kalau kamu tidak merasa mendaftar di Snackin, abaikan email ini.</p>
            </td>
          </tr>
        </table>
        <p style="margin:16px 0 0;font-size:11px;color:#9aa5b1;">Snackin - marketplace camilan dari banyak toko.</p>
      </td>
    </tr>
  </table>
</body>
</html>
