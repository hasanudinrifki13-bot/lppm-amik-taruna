<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Reset Password &mdash; LPPM AMIK Taruna</title>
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
        <h2>BUAT PASSWORD BARU</h2>
        <p>Silakan masukkan password baru untuk akun Anda.</p>
      </div>

      <div class="card-body">
        @if (session('error'))
            <div class="alert alert-danger font-weight-bold">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.otp.update') }}" class="needs-validation" novalidate="">
          @csrf
          <input type="hidden" name="email" value="{{ $email }}">

          <div class="form-group">
            <label for="password" class="font-weight-bold">PASSWORD BARU</label>
            <div class="input-group" style="position: relative;">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-lock"></i></div>
                </div>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autofocus placeholder="Minimal 8 karakter" style="padding-right: 40px;">
                <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 10; cursor: pointer;" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')">
                    <i class="fas fa-eye text-muted" id="togglePasswordIcon"></i>
                </div>
            </div>
            @error('password')
              <div class="invalid-feedback d-block font-weight-bold mt-2">
                {{ $message }}
              </div>
            @enderror
          </div>

          <div class="form-group">
            <label for="password_confirmation" class="font-weight-bold">KONFIRMASI PASSWORD</label>
            <div class="input-group" style="position: relative;">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-lock"></i></div>
                </div>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required placeholder="Ulangi password baru" style="padding-right: 40px;">
                <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 10; cursor: pointer;" onclick="togglePasswordVisibility('password_confirmation', 'toggleConfirmPasswordIcon')">
                    <i class="fas fa-eye text-muted" id="toggleConfirmPasswordIcon"></i>
                </div>
            </div>
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-block btn-login-neu">
              SIMPAN PASSWORD <i class="fas fa-save ml-2"></i>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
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
