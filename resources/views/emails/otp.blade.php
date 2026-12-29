<!DOCTYPE html>
<html>
<head>
    <title>Kode OTP Reset Password</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div style="text-align: center; margin-bottom: 15px;">
            @if(!empty($logoDataUri))
            <img src="{{ $logoDataUri }}" alt="LPPM AMIK Taruna" style="max-height: 65px; width: auto;">
            @else
            <div style="color:#333; font-size:18px; font-weight:bold;">LPPM AMIK Taruna</div>
            @endif
        </div>
        <h2 style="color: #2c3e50; text-align: center; margin-top: 5px;">Reset Password LPPM AMIK Taruna</h2>
        <p style="font-size: 16px; color: #555;">Halo,</p>
        <p style="font-size: 16px; color: #555;">Kami menerima permintaan reset password untuk akun Anda. Silakan gunakan kode OTP 6-digit berikut untuk memverifikasi permintaan Anda:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <span style="display: inline-block; padding: 15px 30px; background-color: #f8f9fa; border: 2px dashed #007bff; border-radius: 8px; font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #007bff;">
                {{ $otp }}
            </span>
        </div>
        
        <p style="font-size: 14px; color: #777;"><em>Kode ini berlaku selama 15 menit. Jika Anda tidak meminta reset password, silakan abaikan email ini.</em></p>
        <br>
        <p style="font-size: 14px; color: #777;">Terima kasih,<br>Sistem LPPM AMIK Taruna Probolinggo</p>
    </div>
</body>
</html>
