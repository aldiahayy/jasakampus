<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi JasaKampus</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #FDF8F5; padding: 24px; color: #1F2937;">
    <div style="max-width: 480px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; padding: 32px; border: 1px solid #E5E7EB;">
        <p style="font-size: 12px; font-weight: bold; letter-spacing: 2px; color: #7A1C33; margin: 0;">JASAKAMPUS</p>
        <h2 style="margin-top: 8px; color: #111827;">Verifikasi Alamat Email</h2>
        <p style="font-size: 14px; line-height: 1.6; color: #4B5563;">
            Halo <strong>{{ $nama }}</strong>, masukkan kode verifikasi 6 digit berikut untuk menyelesaikan pendaftaran akun JasaKampus Anda:
        </p>

        <div style="margin: 24px 0; padding: 16px; background-color: #F5E6DC; border-radius: 12px; text-align: center;">
            <span style="font-size: 28px; font-weight: bold; letter-spacing: 8px; color: #7A1C33;">{{ $kodeOtp }}</span>
        </div>

        <p style="font-size: 12px; color: #6B7280; line-height: 1.5;">
            Kode ini berlaku selama <strong>10 menit</strong>. Abaikan email ini jika Anda tidak merasa melakukan pendaftaran.
        </p>
    </div>
</body>
</html>