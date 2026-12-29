<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Lupa Password &mdash; LPPM AMIK Taruna</title>
  <link rel="icon" type="image/png" href="{{ asset('img/lppmlogo.png') }}">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
  <link rel="stylesheet" href="{{ asset('assets/css/neubrutalism.css') }}">

  <style>
    body {
      background-color: var(--neu-bg) !important;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      font-family: var(--neu-font) !important;
    }

    .login-container {
        width: 100%;
        max-width: 450px;
        padding: 20px;
        animation: neu-slide-up 0.6s ease forwards;
    }

    .card.neu-card-login {
        padding: 20px;
        background: #fff;
    }

    .card-header-neu {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: var(--neu-border);
    }

    .card-header-neu h2 {
        font-weight: 800;
        text-transform: uppercase;
        color: var(--neu-primary);
        font-size: 24px;
        margin-bottom: 10px;
    }

    .card-header-neu p {
        font-weight: 600;
        font-size: 14px;
        color: #666;
    }

    .input-group-text {
        border: var(--neu-border) !important;
        border-right: none !important;
        background-color: var(--neu-primary) !important;
        color: #fff !important;
    }

    .form-control {
        border-radius: 0 var(--neu-radius) var(--neu-radius) 0 !important;
        height: 55px !important;
    }

    .btn-login-neu {
        height: 60px !important;
        font-size: 18px !important;
        background-color: var(--neu-primary) !important;
        color: #fff !important;
        margin-top: 20px;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="card neu-card neu-card-login">
      <div class="card-header-neu">
        <h2>LUPA PASSWORD</h2>
        <p>Masukkan email Anda untuk menerima kode OTP 6-Digit.</p>
      </div>

      <div class="card-body">
        @if (session('status') || session('error'))
            <div class="alert alert-{{ session('error') ? 'danger' : 'success' }} font-weight-bold">
                {{ session('status') ?? session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate="">
          @csrf

          <div class="form-group">
            <label for="email" class="font-weight-bold">ALAMAT EMAIL</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-envelope"></i></div>
                </div>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan Email Terdaftar">
            </div>
            @error('email')
              <div class="invalid-feedback d-block font-weight-bold mt-2">
                {{ $message }}
              </div>
            @enderror
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-block btn-login-neu">
              KIRIM KODE OTP <i class="fas fa-paper-plane ml-2"></i>
            </button>
          </div>
          
          <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-dark font-weight-bold"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Login</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
