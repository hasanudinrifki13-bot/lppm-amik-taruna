<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Verifikasi OTP &mdash; LPPM AMIK Taruna</title>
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
        font-size: 24px !important;
        letter-spacing: 10px;
        text-align: center;
    }

    .btn-login-neu {
        height: 60px !important;
        font-size: 18px !important;
        background-color: var(--neu-green) !important;
        color: #fff !important;
        margin-top: 20px;
        border: 2px solid var(--neu-black) !important;
        box-shadow: 4px 4px 0 var(--neu-black) !important;
        transition: all 0.2s ease;
    }
    .btn-login-neu:hover {
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0 var(--neu-black) !important;
    }
    .btn-login-neu:active {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 var(--neu-black) !important;
    }

    /* SWEETALERT NEUBRUTALISM */
    .swal2-neubrutalism {
        border: 4px solid var(--neu-black) !important;
        border-radius: var(--neu-radius) !important;
        box-shadow: 10px 10px 0 var(--neu-black) !important;
    }
    .swal2-neubrutalism .swal2-title {
        color: var(--neu-black) !important;
        font-weight: 800 !important;
        text-transform: uppercase;
    }
    .swal2-neubrutalism .swal2-confirm {
        background-color: var(--neu-primary) !important;
        color: white !important;
        border: 3px solid var(--neu-black) !important;
        box-shadow: 4px 4px 0 var(--neu-black) !important;
        border-radius: 5px !important;
        font-weight: 700 !important;
    }
  </style>
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <div class="login-container">
    <div class="card neu-card neu-card-login">
      <div class="card-header-neu">
        <h2>VERIFIKASI OTP</h2>
        <p>Masukkan 6 digit kode OTP yang telah dikirim ke email <b>{{ $email }}</b></p>
      </div>

      <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success font-weight-bold">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger font-weight-bold">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.otp.verify') }}" class="needs-validation" novalidate="">
          @csrf
          <input type="hidden" name="email" value="{{ $email }}">

          <div class="form-group">
            <label for="otp" class="font-weight-bold text-center d-block">KODE OTP 6-DIGIT</label>
            <input id="otp" type="text" class="form-control @error('otp') is-invalid @enderror" name="otp" required autofocus maxlength="6" pattern="\d{6}">
            @error('otp')
              <div class="invalid-feedback d-block font-weight-bold mt-2 text-center">
                {{ $message }}
              </div>
            @enderror
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-block btn-login-neu">
              VERIFIKASI KODE <i class="fas fa-check-circle ml-2"></i>
            </button>
          </div>
          
          <div class="mt-4 text-center">
            <a href="{{ route('password.request') }}" class="text-dark font-weight-bold">Request ulang OTP</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'KODE SALAH!',
            text: "Kode OTP tidak cocok! Silakan periksa kembali email Anda dan masukkan kode yang benar.",
            customClass: { popup: 'swal2-neubrutalism' }
        });
    @endif
  </script>
</body>
</html>
