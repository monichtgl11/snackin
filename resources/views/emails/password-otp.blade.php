<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Kode verifikasi Snackin</title></head>
<body style="margin:0;padding:0;background:#f7f3ea;font-family:Arial,Helvetica,sans-serif;color:#1f2933;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ea;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:20px;padding:32px;border:1px solid #eadfce;">
          <tr>
            <td>
              <div style="font-size:20px;font-weight:800;color:#14532d;">Snackin</div>
              <h1 style="margin:20px 0 8px;font-size:22px;color:#14532d;">Kode verifikasi ganti password</h1>
              <p style="margin:0 0 16px;font-size:14px;line-height:1.6;color:#52606d;">Halo {{ $userName }},</p>
              <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#52606d;">Gunakan kode berikut untuk mengonfirmasi perubahan password akun Snackin kamu:</p>
              <div style="margin:0 0 20px;padding:18px 20px;border-radius:14px;background:#f0fdf4;border:1px solid #bbf7d0;text-align:center;font-size:32px;font-weight:800;letter-spacing:8px;color:#14532d;">{{ $code }}</div>
              <p style="margin:0 0 20px;font-size:13px;line-height:1.6;color:#52606d;">Kode berlaku selama {{ $expiresIn }}. Jangan bagikan kode ini kepada siapa pun.</p>
              <p style="margin:0;font-size:12px;line-height:1.6;color:#7b8794;">Kalau kamu tidak meminta perubahan password, abaikan email ini dan password lama tetap aman.</p>
            </td>
          </tr>
        </table>
        <p style="margin:16px 0 0;font-size:11px;color:#9aa5b1;">Snackin - marketplace camilan dari banyak toko.</p>
      </td>
    </tr>
  </table>
</body>
</html>
