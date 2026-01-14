<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi Email</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            color: #dc2626;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .content {
            margin: 20px 0;
            line-height: 1.6;
            color: #333;
        }
        .verification-code {
            background-color: #f9f9f9;
            border: 2px solid #dc2626;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
        }
        .code {
            font-size: 36px;
            font-weight: bold;
            color: #dc2626;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
        }
        .expiry {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #dc2626;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">GoLanding</div>
        </div>

        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            
            <p>Terima kasih telah mendaftar di GoLanding! Kami senang memiliki Anda sebagai bagian dari komunitas kami.</p>
            
            <p>Untuk menyelesaikan proses registrasi, silakan gunakan kode verifikasi di bawah ini:</p>

            <div class="verification-code">
                <div class="code">{{ $verificationCode }}</div>
                <div class="expiry">Kode ini berlaku selama 1 jam</div>
            </div>

            <div class="warning">
                <strong>⚠️ Penting:</strong> Jangan bagikan kode ini kepada siapa pun. Tim GoLanding tidak akan pernah meminta kode ini melalui pesan atau panggilan telepon.
            </div>

            <p>Jika Anda tidak melakukan pendaftaran ini, abaikan email ini dan akun tidak akan dibuat.</p>

            <p>Butuh bantuan? Hubungi tim support kami di <strong>support@golanding.com</strong></p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} GoLanding. Semua hak dilindungi.</p>
            <p>Jalan Gatot Subroto No. 123, Jakarta, Indonesia</p>
        </div>
    </div>
</body>
</html>
