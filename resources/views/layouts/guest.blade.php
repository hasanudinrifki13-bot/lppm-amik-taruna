<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>LPPM - AMIK Taruna Probolinggo</title>
    {{-- Layout publik tampilan awal, dikembalikan 29 Des 2026 --}}
    <link rel="icon" type="image/png" href="{{ asset('img/logo-amik-taruna.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/neubrutalism.css') }}?v={{ filemtime(public_path('assets/css/neubrutalism.css')) }}">
    <style>
        #announcement .section-title-custom{
            display:inline-block; background:#fff; color:#127a43; border:1px solid #cfe3d4;
            border-radius:999px; padding:14px 34px; box-shadow:0 12px 30px rgba(18,122,67,.14);
            font-size:28px; letter-spacing:.02em;
        }
        #announcement .nav-pills .nav-link{ border-radius:999px !important; color:#127a43 !important; background:#e7f2ea !important; padding:12px 26px !important; }
        #announcement .nav-pills .nav-link.active{ background:linear-gradient(135deg,#1a9c5b,#127a43) !important; color:#fff !important; box-shadow:0 10px 24px rgba(18,122,67,.28); }
        #announcement .nav-pills .badge{ background:#fff !important; color:#127a43 !important; }
        #announcement .card{ border:1px solid #dfe8e0 !important; box-shadow:0 14px 34px rgba(32,64,39,.10) !important; border-radius:18px !important; overflow:hidden; transition:transform .18s ease, box-shadow .18s ease; }
        #announcement .card:hover{ transform:translateY(-4px); box-shadow:0 20px 44px rgba(32,64,39,.16) !important; }
        #announcement .card-img-top{ border-bottom:none !important; }
        #announcement .card-body h5{ color:#173d26; line-height:1.4; }
        #announcement .card-body p{ color:#43544a; line-height:1.65; }
        #announcement .badge-warning{ background:#e7f2ea !important; color:#127a43 !important; }
        #announcement .modal-content{ border:none !important; box-shadow:0 24px 60px rgba(0,0,0,.22) !important; border-radius:18px !important; }
        #announcement .modal-header{ background:#127a43 !important; color:#fff !important; border-bottom:none !important; }
        #announcement .modal-header .close{ color:#fff !important; opacity:.9; }
        #announcement .btn-outline-dark{ border-color:#127a43 !important; color:#127a43 !important; border-radius:999px !important; padding:12px 28px !important; }
        #announcement .btn-outline-dark:hover{ background:#127a43 !important; color:#fff !important; }
        .navbar-guest .navbar-brand { display:flex !important; align-items:center !important; gap:12px; padding:6px 0 !important; }
        .navbar-guest .navbar-brand img { width:44px !important; height:44px !important; object-fit:contain !important; }
        .navbar-guest .btn-login {
            background: linear-gradient(135deg, #1a9c5b 0%, #127a43 100%) !important;
            color: #fff !important; border: none !important; border-radius: 999px !important;
            box-shadow: 0 8px 20px rgba(18,122,67,.28) !important;
            padding: 10px 22px !important; font-weight: 700 !important;
        }
        .navbar-guest .btn-login:hover { transform: translateY(-1px); box-shadow: 0 12px 26px rgba(18,122,67,.34) !important; }
        html, body {
            overflow-x: hidden !important;
            max-width: 100vw !important;
        }
        @media (max-width: 767.98px) {
            .navbar-brand {
                font-size: 16px !important;
            }
            .navbar-brand img {
                width: 50px !important;
            }
            .container {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
        }

        /* Bagian setelah hero: bayangan lembut, tanpa kotak hitam tebal */
        .section-title-custom{ display:inline-block !important; background:#fff !important; color:#127a43 !important; border:1px solid #cfe3d4 !important; border-radius:999px !important; padding:14px 34px !important; box-shadow:0 10px 26px rgba(18,122,67,.13) !important; font-size:28px !important; letter-spacing:.02em !important; }
        main .card, section .card{ border:1px solid #e0e9e1 !important; border-radius:18px !important; box-shadow:0 12px 30px rgba(32,64,39,.09) !important; overflow:hidden; transition:transform .18s ease, box-shadow .18s ease; }
        main .card:hover, section .card:hover{ transform:translateY(-4px); box-shadow:0 18px 40px rgba(32,64,39,.14) !important; }
        main .btn-dark, section .btn-dark{ background:linear-gradient(135deg,#1a9c5b,#127a43) !important; border:none !important; border-radius:999px !important; box-shadow:0 8px 20px rgba(18,122,67,.25) !important; color:#fff !important; }
        main .btn-outline-dark, section .btn-outline-dark{ border:1.5px solid #127a43 !important; color:#127a43 !important; border-radius:999px !important; box-shadow:none !important; background:#fff !important; }
        main .btn-outline-dark:hover, section .btn-outline-dark:hover{ background:#127a43 !important; color:#fff !important; }
        .lppm-stat{ border:1px solid #e0e9e1 !important; border-radius:18px !important; box-shadow:0 12px 30px rgba(32,64,39,.09) !important; }
        @media (max-width:767.98px){ .section-title-custom{ font-size:21px !important; padding:11px 22px !important; } }
        .neu-ticker{ background:#127a43 !important; border:none !important; }
        .neu-ticker-inner{ color:#fff !important; }
    </style>
    @stack('styles')
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-guest sticky-top">
            <div class="container">
                <a class="navbar-brand font-weight-bold" href="#">
                    <img src="{{ asset('img/logo-amik-taruna.png') }}" width="75" class="mr-2">
                    LPPM AMIK TARUNA
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="tentangDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Tentang
                            </a>
                            <div class="dropdown-menu" aria-labelledby="tentangDropdown" style="border: 2px solid #2d2d2d; box-shadow: 4px 4px 0 #2d2d2d; border-radius: 10px;">
                                <a class="dropdown-item font-weight-bold" href="{{ url('/') }}#tentang">Tentang LPPM</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item font-weight-bold" href="{{ route('publik.pengumuman') }}">
                                    <i class="fas fa-bullhorn text-warning mr-2"></i>Pengumuman
                                </a>
                                <a class="dropdown-item font-weight-bold" href="{{ route('publik.berita') }}">
                                    <i class="fas fa-newspaper text-primary mr-2"></i>Berita
                                </a>
                            </div>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('publik.penelitian') }}">Penelitian</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('publik.pengabdian') }}">Pengabdian</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}#publikasi">Publikasi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}#kontak">Kontak</a></li>
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item"><a class="nav-link btn-login ml-lg-3" href="{{ url('/dashboard') }}">Login</a></li>
                            @else
                                <li class="nav-item"><a class="nav-link btn-login ml-lg-3" href="{{ route('login') }}">Login</a></li>
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <div class="main-content-guest">
            @yield('content')
        </div>

        <footer class="main-footer" style="color: #000 !important; background: #fff !important; border-top: 3px solid #000 !important; padding: 30px 0 !important;">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="font-weight-bold" style="color: #000 !important;">LPPM AMIK Taruna</h5>
                        <p class="small font-weight-bold" style="color: #000 !important;">Lembaga Penelitian dan Pengabdian Masyarakat <br> AMIK Taruna Probolinggo.</p>
                    </div>
                    <div class="col-md-6 text-md-right">
                        <p class="small font-weight-bold" style="color: #000 !important;">&copy; 2026 AMIK Taruna Probolinggo.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/stisla.js') }}"></script>
    <script src="{{ asset('assets/js/neubrutalism.js') }}"></script>
    @stack('scripts')
<script src="https://instant.page/5.2.0" type="module" integrity="sha384-jnZcgo91w6Ydn105d10P6r1AItEAhw8Xm8d6V4R8s/EwL/x0Q4u/A2g8G/K5FxlH"></script>
</body>
</html>

