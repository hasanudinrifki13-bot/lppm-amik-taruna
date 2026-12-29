<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>419 - Sesi Kedaluwarsa | LPPM AMIK Taruna</title>
  <link rel="icon" type="image/png" href="{{ asset('img/lppmlogo.png') }}">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
  <link rel="stylesheet" href="{{ asset('assets/css/neubrutalism.css') }}">

  <style>
    body {
      background-color: var(--neu-bg, #f4f6f9) !important;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      font-family: var(--neu-font, 'Nunito', sans-serif) !important;
      padding: 20px;
    }
    .error-card {
      max-width: 500px;
      width: 100%;
      background: #ffffff;
      border: 3px solid #1a1a1a;
      border-radius: 16px;
      box-shadow: 8px 8px 0px #1a1a1a;
      padding: 40px 30px;
      text-align: center;
    }
    .error-logo {
      width: 100px;
      height: 100px;
      object-fit: contain;
      background: #fff;
      border: 3px solid #1a1a1a;
      border-radius: 50%;
      padding: 10px;
      box-shadow: 4px 4px 0px #1a1a1a;
      margin-bottom: 24px;
    }
    .error-code {
      display: inline-block;
      background: #ffc107;
      color: #1a1a1a;
      font-weight: 900;
      font-size: 20px;
      padding: 6px 16px;
      border: 2px solid #1a1a1a;
      border-radius: 20px;
      box-shadow: 3px 3px 0px #1a1a1a;
      margin-bottom: 16px;
    }
    .error-title {
      font-weight: 800;
      font-size: 24px;
      color: #1a1a1a;
      margin-bottom: 12px;
    }
    .error-desc {
      color: #666;
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 28px;
    }
    .btn-action {
      background: #0056b3;
      color: #fff !important;
      font-weight: 800;
      border: 3px solid #1a1a1a;
      border-radius: 10px;
      box-shadow: 4px 4px 0px #1a1a1a;
      padding: 12px 24px;
      text-decoration: none;
      display: inline-block;
      transition: all 0.2s ease;
    }
    .btn-action:hover {
      transform: translate(-2px, -2px);
      box-shadow: 6px 6px 0px #1a1a1a;
    }
    .btn-secondary-action {
      background: #e9ecef;
      color: #1a1a1a !important;
      font-weight: 700;
      border: 2px solid #1a1a1a;
      border-radius: 10px;
      box-shadow: 3px 3px 0px #1a1a1a;
      padding: 10px 20px;
      text-decoration: none;
      display: inline-block;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="error-card">
    <img src="{{ asset('img/lppmlogo.png') }}" alt="Logo LPPM AMIK Taruna" class="error-logo">
    <br>
    <div class="error-code">ERROR 419</div>
    <h1 class="error-title">Sesi Halaman Kedaluwarsa</h1>
    <p class="error-desc">
      Halaman ini sudah terlalu lama tidak aktif atau token keamanan telah kedaluwarsa demi menjaga privasi & keamanan akun Anda. Silakan muat ulang halaman atau login kembali.
    </p>
    <div>
      <a href="{{ route('login') }}" class="btn-action">
        <i class="fas fa-sign-in-alt mr-2"></i> Login Kembali
      </a>
      <br>
      <a href="{{ url('/') }}" class="btn-secondary-action">
        <i class="fas fa-home mr-2"></i> Ke Halaman Utama
      </a>
    </div>
  </div>
</body>
</html>
