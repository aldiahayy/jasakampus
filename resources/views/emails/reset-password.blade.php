<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password JasaKampus</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #FDF8F5; padding: 24px; color: #1F2937;">
    <div style="max-width: 480px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; padding: 32px; border: 1px solid #E5E7EB;">
        <p style="font-size: 12px; font-weight: bold; letter-spacing: 2px; color: #7A1C33; margin: 0;">JASAKAMPUS</p>
        <h2 style="margin-top: 8px; color: #111827;">Permintaan Reset Password</h2>
        <p style="font-size: 14px; line-height: 1.6; color: #4B5563;">
            Halo <strong>{{ $pengguna->nama }}</strong>, kami menerima permintaan untuk mengatur ulang password akun JasaKampus Anda. Klik tombol di bawah ini untuk membuat password baru:
        </p>

        <div style="margin: 28px 0; text-align: center;">
            <a href="{{ $resetUrl }}"
               style="display: inline-block; padding: 12px 28px; background-color: #7A1C33; color: #FFFFFF; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 14px;">
                Atur Ulang Password
            </a>
        </div>

        <p style="font-size: 12px; color: #6B7280; line-height: 1.5;">
            Tautan ini hanya berlaku selama <strong>30 menit</strong> dan hanya dapat digunakan satu kali. Jika Anda tidak meminta reset password, abaikan saja email ini.
        </p>
    </div>
</body>
</html>