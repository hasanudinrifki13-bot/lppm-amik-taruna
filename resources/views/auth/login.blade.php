<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Login &mdash; LPPM AMIK Taruna</title>
  <link rel="icon" type="image/png" href="{{ asset('img/logo-amik-taruna.png') }}">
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

    .login-brand {
        margin-bottom: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-brand img {
        width: 120px;
        height: 120px;
        object-fit: contain;
        background-color: var(--neu-primary-light) !important;
        padding: 10px !important;
        border: 3px solid var(--neu-black) !important;
        border-radius: 50% !important;
        box-shadow: var(--neu-shadow-lg) !important;
    }

    .card.neu-card-login {
        padding: 20px;
        background: #fff;
    }

    .card-header-neu {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: var(--neu-border);
    }

    .card-header-neu h2 {
        font-weight: 800;
        text-transform: uppercase;
        color: var(--neu-primary);
        font-size: 28px;
        margin-bottom: 10px;
    }

    .card-header-neu p {
        font-weight: 600;
        font-size: 16px;
        color: #666;
    }

    .form-group label {
        font-size: 14px !important;
        letter-spacing: 0.5px;
    }

    .input-group-text {
        border: var(--neu-border) !important;
        border-right: none !important;
        background-color: var(--neu-primary) !important;
        color: #fff !important;
        border-radius: var(--neu-radius) 0 0 var(--neu-radius) !important;
    }

    .form-control {
        border-radius: 0 var(--neu-radius) var(--neu-radius) 0 !important;
        height: 55px !important;
        font-size: 16px !important;
    }

    .btn-login-neu {
        height: 60px !important;
        font-size: 18px !important;
        background-color: var(--neu-primary) !important;
        color: #fff !important;
        margin-top: 20px;
    }

    .footer-login {
        margin-top: 30px;
        text-align: center;
        font-weight: 700;
        color: var(--neu-black);
        font-size: 14px;
    }
  </style>
  <link rel="stylesheet" href="{{ asset('assets/css/modern-elegant.css') }}?v={{ filemtime(public_path('assets/css/modern-elegant.css')) }}">
</head>

<body>
  <div class="login-container">
    <div class="login-brand">
      <img src="{{ asset('img/logo-amik-taruna.png') }}" alt="logo">
    </div>

    <div class="card neu-card neu-card-login">
      <div class="card-header-neu">
        <h2>Portal LPPM</h2>
        <p>Akses Sistem Informasi Penelitian & Pengabdian</p>
      </div>

      <div class="card-body">
        @if (session('warning'))
          <div class="alert alert-warning font-weight-bold" style="border: 2px solid var(--neu-black); box-shadow: 3px 3px 0 var(--neu-black); border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('warning') }}
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger font-weight-bold" style="border: 2px solid var(--neu-black); box-shadow: 3px 3px 0 var(--neu-black); border-radius: 8px;">
            <i class="fas fa-times-circle mr-2"></i>{{ session('error') }}
          </div>
        @endif

        @if (session('status'))
          <div class="alert alert-success font-weight-bold" style="border: 2px solid var(--neu-black); box-shadow: 3px 3px 0 var(--neu-black); border-radius: 8px;">
            <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="">
          @csrf

          <div class="form-group">
            <label for="login">NUPTK / NIM / Email</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-user"></i></div>
                </div>
                <input id="login" type="text" class="form-control @error('login') is-invalid @enderror" name="login" value="{{ old('login') }}" required autofocus placeholder="Masukkan NUPTK / NIM / Email">
            </div>
            @error('login')
              <div class="invalid-feedback d-block font-weight-bold mt-2">
                {{ $message }}
              </div>
            @enderror
          </div>

          <div class="form-group">
            <div class="d-block">
                <label for="password" class="control-label">Password</label>
            </div>
            <div class="input-group" style="position: relative;">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-lock"></i></div>
                </div>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="Masukkan Password" style="padding-right: 40px;">
                <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 10; cursor: pointer;" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')">
                    <i class="fas fa-eye text-muted" id="togglePasswordIcon"></i>
                </div>
            </div>
            @error('password')
              <div class="invalid-feedback d-block font-weight-bold mt-2">
                {{ $message }}
              </div>
            @enderror
            <div class="float-right">
                    <a href="{{ route('password.request') }}" class="text-small font-weight-bold" style="color: var(--neu-primary);">
                        Lupa Password?
                    </a>
                </div>
          </div>

          <div class="form-group">
            <div class="custom-control custom-checkbox">
              <input type="checkbox" name="remember" class="custom-control-input" id="remember-me">
              <label class="custom-control-label font-weight-bold" for="remember-me">Ingat saya</label>
            </div>
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-block btn-login-neu">
              Masuk ke Sistem <i class="fas fa-sign-in-alt ml-2"></i>
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="footer-login">
        &copy; {{ date('Y') }} AMIK Taruna Probolinggo
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  <script>
      function togglePasswordVisibility(inputId, iconId) {
          const input = document.getElementById(inputId);
          const icon = document.getElementById(iconId);
          if (input.type === 'password') {
              input.type = 'text';
              icon.classList.remove('fa-eye');
              icon.classList.add('fa-eye-slash');
          } else {
              input.type = 'password';
              icon.classList.remove('fa-eye-slash');
              icon.classList.add('fa-eye');
          }
      }
  </script>
</body>
</html>
