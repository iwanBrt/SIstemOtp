<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kode OTP</title>
  </head>
  <body style="font-family: ui-sans-serif, system-ui; background:#f8fafc; padding:24px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; margin:auto; background:#ffffff; border-radius:12px; padding:24px;">
      <tr><td>
        <h2 style="margin:0 0 8px; color:#0f172a;">Halo, {{ $name }}</h2>
        <p style="margin:0 0 16px; color:#334155;">Berikut adalah kode OTP {{ $purpose }} Anda:</p>
        <div style="text-align:center; padding:24px;">
          <div style="font-size:32px; letter-spacing:8px; font-weight:700; color:#111827;">{{ $code }}</div>
        </div>
        <p style="margin:0 0 8px; color:#334155;">Kode ini berlaku selama 5 menit.</p>
        <p style="margin:0; color:#64748b; font-size:12px;">Abaikan email ini jika Anda tidak meminta kode.</p>
      </td></tr>
    </table>
  </body>
  </html>


