@extends('layouts.guest')

@section('content')
<div class="main-content-landing">
    {{-- HERO SECTION NEUBRUTALISM (tampilan awal, dikembalikan 29 Des 2026) --}}
    <section class="hero-section neu-animate-pop position-relative" style="padding: 120px 0 140px 0; overflow: hidden; background-color: var(--neu-primary);">
        {{-- Background Decorations --}}
        <div class="position-absolute" style="top: 10%; left: 5%; opacity: 0.8; animation: float 6s ease-in-out infinite;">
            <div style="width: 80px; height: 80px; background-color: var(--neu-yellow); border: 4px solid var(--neu-black); border-radius: 50%; box-shadow: 6px 6px 0px var(--neu-black);"></div>
        </div>
        <div class="position-absolute" style="bottom: 20%; right: 5%; opacity: 0.8; animation: float 5s ease-in-out infinite reverse;">
            <div style="width: 100px; height: 100px; background-color: var(--neu-red); border: 4px solid var(--neu-black); transform: rotate(15deg); box-shadow: 6px 6px 0px var(--neu-black);"></div>
        </div>
        <div class="position-absolute d-none d-md-block" style="top: 20%; right: 40%; opacity: 0.8; animation: float 7s ease-in-out infinite;">
            <div style="width: 0; height: 0; border-left: 40px solid transparent; border-right: 40px solid transparent; border-bottom: 70px solid var(--neu-blue); filter: drop-shadow(6px 6px 0px var(--neu-black));"></div>
        </div>
        <div class="position-absolute d-none d-md-block" style="bottom: 10%; left: 30%; opacity: 0.8; animation: float 4s ease-in-out infinite;">
            <div style="width: 60px; height: 20px; background-color: var(--neu-green); border: 3px solid var(--neu-black); transform: rotate(-25deg); box-shadow: 4px 4px 0px var(--neu-black);"></div>
        </div>


        <div class="container position-relative" style="z-index: 10;">
            <div class="row align-items-center">
                <div class="col-lg-7 text-center text-lg-left mb-5 mb-lg-0">
                    <div class="d-inline-block px-3 py-1 mb-4" style="background-color: var(--neu-yellow); border: 3px solid var(--neu-black); border-radius: 20px; box-shadow: 4px 4px 0px var(--neu-black); font-weight: bold; color: var(--neu-black); transform: rotate(-2deg);">
                        Pusat Unggulan Riset
                    </div>
                    <h1 class="display-3 font-weight-bold mb-3" style="line-height: 1.1; letter-spacing: -2px; color: var(--neu-white); text-shadow: 4px 4px 0px var(--neu-black), -1px -1px 0 var(--neu-black), 1px -1px 0 var(--neu-black), -1px 1px 0 var(--neu-black), 1px 1px 0 var(--neu-black);">
                        LPPM AMIK TARUNA <br>
                    </h1>
                    <h2 class="h3 mb-4 font-weight-bold" style="color: var(--neu-white); background-color: var(--neu-black); display: inline-block; padding: 5px 15px; border-radius: 8px; transform: rotate(1deg);">Inovasi Teknologi & Pengabdian Masyarakat</h2>
                    <p class="h5 mb-5 font-weight-normal leading-relaxed" style="color: var(--neu-white); text-shadow: 1px 1px 2px rgba(0,0,0,0.5); max-width: 600px;">Wadah kolaborasi sivitas akademika dalam menciptakan solusi teknologi nyata untuk kemajuan masyarakat Probolinggo dan sekitarnya.</p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                        <a href="{{ route('login') }}" class="btn btn-warning btn-lg px-5 py-3 mr-3" style="border: 3px solid var(--neu-black); box-shadow: 6px 6px 0px var(--neu-black); font-weight: 800; border-radius: 8px; text-transform: uppercase; color: var(--neu-black);">
                            AJUKAN PENELITIAN SEKARANG! <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="position-relative w-100" style="perspective: 1000px; padding-top: 30px; padding-right: 20px;">
                        {{-- Main Card --}}
                        <div class="neu-hero-card" style="background: linear-gradient(145deg, var(--neu-yellow) 0%, var(--neu-orange) 100%); border: 5px solid var(--neu-black); border-radius: 24px; box-shadow: 18px 18px 0px var(--neu-black); overflow: visible; transform: rotate(2.5deg); transition: all 0.3s ease; position: relative;">
                            {{-- Titlebar --}}
                            <div style="background-color: var(--neu-black); padding: 12px 16px; display: flex; align-items: center; gap: 8px; border-radius: 18px 18px 0 0;">
                                <div style="width: 14px; height: 14px; background-color: var(--neu-red); border-radius: 50%;"></div>
                                <div style="width: 14px; height: 14px; background-color: var(--neu-yellow); border-radius: 50%;"></div>
                                <div style="width: 14px; height: 14px; background-color: var(--neu-green); border-radius: 50%;"></div>
                                <span style="color: var(--neu-white); font-size: 12px; margin-left: 8px; font-weight: 700; letter-spacing: 1px; opacity: 0.8;">SI-PEKA — LPPM AMIK TARUNA</span>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-4">
                                {{-- Top Logo Row --}}
                                <div class="d-flex align-items-center mb-4" style="background:var(--neu-black); border-radius: 14px; padding: 14px 18px;">
                                    <div style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--neu-primary-dark), var(--neu-primary)); border-radius: 12px; display:flex; align-items:center; justify-content:center; border: 3px solid var(--neu-yellow); flex-shrink:0;">
                                        <i class="fas fa-flask fa-lg" style="color: var(--neu-yellow); animation: bounce 2.5s infinite;"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div style="color: var(--neu-white); font-weight: 900; font-size: 20px; line-height: 1.1;">SI-PEKA</div>
                                        <div style="color: var(--neu-white); font-size: 12px; font-weight: 600; opacity: 0.8;">Sistem Informasi LPPM</div>
                                    </div>
                                    <div class="ml-auto">
                                        <span style="background: var(--neu-green); color: var(--neu-white); font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 20px; border: 2px solid var(--neu-black); white-space:nowrap;">● ONLINE</span>
                                    </div>
                                </div>

                                {{-- Stats Grid --}}
<div class="row no-gutters" style="gap: 0;">
    <div class="col-6 pr-2 mb-3">
        <div style="background: var(--neu-blue); border: 3px solid var(--neu-black); border-radius: 14px; padding: 14px; box-shadow: 4px 4px 0 var(--neu-black); text-align:center;">
            <i class="fas fa-microscope fa-2x mb-2" style="color: var(--neu-white);"></i>
            <div style="font-size: 28px; font-weight: 900; color: var(--neu-white); line-height:1;">{{ $penelitianCount }}</div>
            <div style="font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.8); text-transform:uppercase; letter-spacing:0.5px;">Penelitian</div>
        </div>
    </div>
    <div class="col-6 pl-2 mb-3">
        <div style="background: var(--neu-green); border: 3px solid var(--neu-black); border-radius: 14px; padding: 14px; box-shadow: 4px 4px 0 var(--neu-black); text-align:center;">
            <i class="fas fa-hands-helping fa-2x mb-2" style="color: var(--neu-black);"></i>
            <div style="font-size: 28px; font-weight: 900; color: var(--neu-white); line-height:1;">{{ $pengabdianCount }}</div>
            <div style="font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.8); text-transform:uppercase; letter-spacing:0.5px;">Pengabdian</div>
        </div>
    </div>
    <div class="col-6 pr-2">
        <div style="background: var(--neu-primary-light); border: 3px solid var(--neu-black); border-radius: 14px; padding: 14px; box-shadow: 4px 4px 0 var(--neu-black); text-align:center;">
            <i class="fas fa-users fa-2x mb-2" style="color: var(--neu-black);"></i>
            <div style="font-size: 28px; font-weight: 900; color: var(--neu-black); line-height:1;">{{ $dosenCount }}</div>
            <div style="font-size: 11px; font-weight: 700; color: var(--neu-black); text-transform:uppercase; letter-spacing:0.5px; opacity:0.8;">Dosen Aktif</div>
        </div>
    </div>
    <div class="col-6 pl-2">
        <div style="background: var(--neu-red); border: 3px solid var(--neu-black); border-radius: 14px; padding: 14px; box-shadow: 4px 4px 0 var(--neu-black); text-align:center;">
            <i class="fas fa-file-alt fa-2x mb-2" style="color: var(--neu-white);"></i>
            <div style="font-size: 28px; font-weight: 900; color: var(--neu-white); line-height:1;">{{ $publikasiCount }}</div>
            <div style="font-size: 11px; font-weight: 700; color: var(--neu-white); text-transform:uppercase; letter-spacing:0.5px; opacity: 0.8;">Publikasi</div>
        </div>
    </div>
</div>
                            </div>
                        </div>

                        {{-- Floating sticker tag --}}
                        <div class="position-absolute" style="top: -15px; left: -20px; background-color: var(--neu-red); border: 4px solid var(--neu-black); border-radius: 14px; padding: 8px 16px; box-shadow: 5px 5px 0px var(--neu-black); transform: rotate(-8deg); z-index: 10;">
                            <span class="font-weight-bold" style="font-size: 13px; color: var(--neu-white);"><i class="fas fa-star text-warning mr-1"></i> Terpercaya!</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        @keyframes moveDotsSideways {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 320px 0;
            }
        }
        .hero-section::before {
            content: '' !important;
            position: absolute !important;
            inset: 0 !important;
            background-image: radial-gradient(rgba(255, 255, 255, 0.22) 2.5px, transparent 2.5px) !important;
            background-size: 32px 32px !important;
            pointer-events: none !important;
            animation: moveDotsSideways 24s linear infinite !important;
            -webkit-animation: moveDotsSideways 24s linear infinite !important;
            will-change: background-position !important;
            z-index: 1 !important;
        }
        .neu-hero-card:hover {
            transform: rotate(0deg) scale(1.02) !important;
        }
    </style>
    {{-- PENGUMUMAN / BERITA --}}
    <section id="announcement" class="py-5" style="background: #f0f4f8;">
        <div class="container">
            <div class="text-center mb-5 neu-animate-up">
                <h2 class="section-title-custom">PENGUMUMAN &amp; BERITA</h2>
            </div>

            {{-- TABS --}}
            <ul class="nav nav-pills mb-4 justify-content-center" id="announcementTabs" role="tablist">
                <li class="nav-item mr-2">
                    <a class="nav-link active font-weight-bold px-4 py-2" id="tab-pengumuman" data-toggle="pill" href="#pane-pengumuman" role="tab">
                        <i class="fas fa-bullhorn mr-2"></i>Pengumuman
                        @if($pengumuman->isNotEmpty())
                            <span class="badge badge-warning ml-1">{{ $pengumuman->count() }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold px-4 py-2" id="tab-berita" data-toggle="pill" href="#pane-berita" role="tab">
                        <i class="fas fa-newspaper mr-2"></i>Berita
                        @if($berita->isNotEmpty())
                            <span class="badge badge-primary ml-1">{{ $berita->count() }}</span>
                        @endif
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- PENGUMUMAN PANE --}}
                <div class="tab-pane fade show active" id="pane-pengumuman" role="tabpanel">
                    @if($pengumuman->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                            <p class="h5 text-muted">Belum ada pengumuman aktif.</p>
                        </div>
                    @else
                        <div class="row">
                            @foreach($pengumuman as $item)
                                <div class="col-md-4 mb-4 neu-animate-up">
                                    <div class="card h-100" style="border: 2px solid #2d2d2d; box-shadow: 4px 4px 0 #2d2d2d; border-radius: 12px; background: #fff; cursor: pointer;" data-toggle="modal" data-target="#modalDashboardPengumuman{{ $item->id }}">
                                        @if($item->gambar)
                                            <img src="{{ asset('uploads/' . $item->gambar) }}" alt="Gambar" class="card-img-top" style="height: 180px; object-fit: cover; border-bottom: 2px solid #2d2d2d;">
                                        @endif
                                        <div class="card-body">
                                            <span class="badge badge-warning px-3 py-2 mb-3"><i class="fas fa-bullhorn mr-1"></i>PENGUMUMAN</span>
                                            <h5 class="font-weight-bold">{{ $item->judul }}</h5>
                                            <p class="text-muted small">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} &mdash; {{ $item->penulis }}</p>
                                            <p class="font-weight-normal">{{ Str::limit($item->konten, 130) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Detail Pengumuman Dashboard -->
                                <div class="modal fade" id="modalDashboardPengumuman{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                        <div class="modal-content" style="border-radius: 12px; border: 2px solid #2d2d2d; box-shadow: 8px 8px 0 #2d2d2d;">
                                            <div class="modal-header bg-warning" style="border-bottom: 2px solid #2d2d2d;">
                                                <h5 class="modal-title font-weight-bold">{{ $item->judul }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body p-4">
                                                @if($item->gambar)
                                                    <img src="{{ asset('uploads/' . $item->gambar) }}" class="img-fluid rounded border mb-4 w-100" style="object-fit: contain; max-height: 400px;" alt="Gambar Pengumuman">
                                                @endif
                                                <div class="text-muted small mb-3">
                                                    <i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} &nbsp;|&nbsp;
                                                    <i class="fas fa-user mr-1"></i> {{ $item->penulis }} &nbsp;|&nbsp;
                                                    <i class="fas fa-bullhorn mr-1"></i> Pengumuman
                                                </div>
                                                <div style="white-space: pre-line; font-size: 15px; line-height: 1.6;">
                                                    {{ $item->konten }}
                                                </div>
                                                @if($item->file_pdf)
                                                    <hr>
                                                    <div class="mt-3">
                                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                                            <p class="font-weight-bold mb-0"><i class="fas fa-paperclip mr-1"></i> Lampiran Dokumen:</p>
                                                            <a href="{{ asset('uploads/' . $item->file_pdf) }}" target="_blank" class="btn btn-sm btn-danger font-weight-bold"><i class="fas fa-external-link-alt mr-1"></i> Buka di Tab Baru</a>
                                                        </div>
                                                        <iframe src="{{ asset('uploads/' . $item->file_pdf) }}" style="width:100%; height:500px; border:2px solid #2d2d2d; border-radius:8px;" frameborder="0">
                                                            <p>Browser Anda tidak mendukung preview PDF. <a href="{{ asset('uploads/' . $item->file_pdf) }}" target="_blank">Klik di sini untuk membuka.</a></p>
                                                        </iframe>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer bg-light" style="border-top: 2px solid #2d2d2d;">
                                                <button type="button" class="btn btn-dark font-weight-bold" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('publik.pengumuman') }}" class="btn btn-outline-dark btn-lg font-weight-bold" style="border-width: 2px;">Lihat Semua Pengumuman <i class="fas fa-arrow-right ml-2"></i></a>
                        </div>
                    @endif
                </div>

                {{-- BERITA PANE --}}
                <div class="tab-pane fade" id="pane-berita" role="tabpanel">
                    @if($berita->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                            <p class="h5 text-muted">Belum ada berita aktif.</p>
                        </div>
                    @else
                        <div class="row">
                            @foreach($berita as $item)
                                <div class="col-md-4 mb-4 neu-animate-up">
                                    <div class="card h-100" style="border: 2px solid #2d2d2d; box-shadow: 4px 4px 0 #2d2d2d; border-radius: 12px; background: #fff; cursor: pointer;" data-toggle="modal" data-target="#modalDashboardBerita{{ $item->id }}">
                                        @if($item->gambar)
                                            <img src="{{ asset('uploads/' . $item->gambar) }}" alt="Gambar" class="card-img-top" style="height: 180px; object-fit: cover; border-bottom: 2px solid #2d2d2d;">
                                        @endif
                                        <div class="card-body">
                                            <span class="badge badge-primary px-3 py-2 mb-3"><i class="fas fa-newspaper mr-1"></i>BERITA</span>
                                            <h5 class="font-weight-bold">{{ $item->judul }}</h5>
                                            <p class="text-muted small">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} &mdash; {{ $item->penulis }}</p>
                                            <p class="font-weight-normal">{{ Str::limit($item->konten, 130) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Detail Berita Dashboard -->
                                <div class="modal fade" id="modalDashboardBerita{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                        <div class="modal-content" style="border-radius: 12px; border: 2px solid #2d2d2d; box-shadow: 8px 8px 0 #2d2d2d;">
                                            <div class="modal-header bg-light" style="border-bottom: 2px solid #2d2d2d;">
                                                <h5 class="modal-title font-weight-bold">{{ $item->judul }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body p-4">
                                                @if($item->gambar)
                                                    <img src="{{ asset('uploads/' . $item->gambar) }}" class="img-fluid rounded border mb-4 w-100" style="object-fit: contain; max-height: 400px;" alt="Gambar Berita">
                                                @endif
                                                <div class="text-muted small mb-3">
                                                    <i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} &nbsp;|&nbsp;
                                                    <i class="fas fa-user mr-1"></i> {{ $item->penulis }} &nbsp;|&nbsp;
                                                    <i class="fas fa-tag mr-1"></i> Berita
                                                </div>
                                                <div style="white-space: pre-line; font-size: 15px; line-height: 1.6;">
                                                    {{ $item->konten }}
                                                </div>
                                                @if($item->file_pdf)
                                                    <hr>
                                                    <div class="mt-3">
                                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                                            <p class="font-weight-bold mb-0"><i class="fas fa-paperclip mr-1"></i> Lampiran Dokumen:</p>
                                                            <a href="{{ asset('uploads/' . $item->file_pdf) }}" target="_blank" class="btn btn-sm btn-danger font-weight-bold"><i class="fas fa-external-link-alt mr-1"></i> Buka di Tab Baru</a>
                                                        </div>
                                                        <iframe src="{{ asset('uploads/' . $item->file_pdf) }}" style="width:100%; height:500px; border:2px solid #2d2d2d; border-radius:8px;" frameborder="0">
                                                            <p>Browser Anda tidak mendukung preview PDF. <a href="{{ asset('uploads/' . $item->file_pdf) }}" target="_blank">Klik di sini untuk membuka.</a></p>
                                                        </iframe>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer bg-light" style="border-top: 2px solid #2d2d2d;">
                                                <button type="button" class="btn btn-dark font-weight-bold" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('publik.berita') }}" class="btn btn-outline-dark btn-lg font-weight-bold" style="border-width: 2px;">Lihat Semua Berita <i class="fas fa-arrow-right ml-2"></i></a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- TICKER --}}
    <div class="neu-ticker py-3" style="background: var(--neu-black); border-top: var(--neu-border); border-bottom: var(--neu-border);">
        <div class="neu-ticker-inner font-weight-bold text-uppercase h5 mb-0" style="color: var(--neu-primary);">
            Pusat Unggulan Teknologi &nbsp;•&nbsp; Pengabdian Masyarakat &nbsp;•&nbsp; Riset Berkualitas &nbsp;•&nbsp; Inovasi Digital &nbsp;•&nbsp;
            Pusat Unggulan Teknologi &nbsp;•&nbsp; Pengabdian Masyarakat &nbsp;•&nbsp; Riset Berkualitas &nbsp;•&nbsp; Inovasi Digital &nbsp;•&nbsp;
        </div>
    </div>

    {{-- TENTANG KAMI --}}
    <section id="tentang" class="py-5 bg-white border-bottom">
        <div class="container py-5">
            <div class="text-center mb-5 neu-animate-up">
                <h2 class="section-title-custom">TENTANG KAMI</h2>
            </div>
            <div class="row justify-content-center text-center">
                <div class="col-lg-8 mb-5 neu-animate-up" style="animation-delay: 0.2s;">
                    <div class="card neu-card p-2 bg-white d-inline-block" style="border-width: 4px !important; box-shadow: 8px 8px 0 var(--neu-black) !important; max-width: 100%;">
                        <img src="{{ asset('img/gedung_amik.jpg') }}" alt="Gedung Sekretariat AMIK Taruna" class="w-100" style="height: auto; max-height: 450px; object-fit: cover; border: 3px solid var(--neu-black); border-radius: var(--neu-radius);">
                    </div>
                </div>
                <div class="col-lg-10 neu-animate-up" style="animation-delay: 0.4s;">
                    <h2 class="font-weight-bold text-dark mb-4" style="font-size: 36px;">Membangun Masa Depan <br> Digital dari Probolinggo</h2>
                    <p class="h5 text-muted leading-relaxed mb-5 font-weight-normal text-justify">AMIK Taruna adalah kampus teknologi informasi yang canggih, menyeluruh, multi budaya dan humanis dengan harga terjangkau. Saat ini, AMIK Taruna terus berusaha menjadi salah satu lembaga Pendidikan yang dipercaya di seluruh masyarakat. Memiliki komitmen kuat untuk membantu siswa mencapai potensi tertingginya akan membawa mereka ke masa depan yang cerah.</p>

                    <div class="row mt-5 text-left">
                        <div class="col-md-12 mb-4">
                            <div class="neu-card p-4 h-100 bg-white text-center">
                                <h4 class="font-weight-bold mb-3"><i class="fas fa-eye text-primary mr-2"></i> VISI</h4>
                                <p class="mb-0 font-weight-bold small">Menjadi perguruan tinggi yang berkualitas di bidang informatika dan komputer, menghasilkan lulusan yang unggul dan mandiri</p>
                            </div>
                        </div>
                        <div class="col-md-12 mb-4">
                            <div class="neu-card p-4 h-100 bg-white">
                                <h4 class="font-weight-bold mb-3 text-center"><i class="fas fa-bullseye text-success mr-2"></i> MISI</h4>

                                <p class="font-weight-bold small mb-1">1. Misi Pendidikan</p>
                                <ul class="small mb-3" style="padding-left: 18px;">
                                    <li class="mb-1">Menyelenggarakan pendidikan tinggi yang didukung ekosistem pembelajaran dengan kurikulum, dosen, dan metode pembelajaran yang berkualitas.</li>
                                    <li>Menghasilkan lulusan yang beriman dan bertakwa kepada Tuhan Yang Maha Esa, berbudi pekerti yang luhur dan berjiwa kewirausahaan.</li>
                                </ul>

                                <p class="font-weight-bold small mb-1">2. Misi Penelitian dan Pengabdian Masyarakat</p>
                                <p class="small mb-3">Menyelenggarakan kegiatan penelitian dan pengabdian kepada masyarakat untuk mengembangkan ilmu pengetahuan yang bermanfaat bagi masyarakat, industri, pemerintah daerah dan pemerintahan desa.</p>

                                <p class="font-weight-bold small mb-1">3. Misi Manajemen</p>
                                <p class="small mb-0">Pengelolaan institusi dilakukan dengan prinsip tata pamong yang baik guna terciptanya suasana yang kondusif dan memberikan dukungan sepenuh-nya kepada Dosen, Tenaga Kependidikan untuk dapat mengembangkan diri dan memberikan kontribusi maksimum pada masyarakat, industri, ilmu pengetahuan dan teknologi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PENELITIAN --}}
    <section id="penelitian" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5 neu-animate-up">
                <h2 class="section-title-custom">PENELITIAN TERBARU</h2>
                <p class="h5 mt-3 text-muted">Aktivitas riset terkini dari para dosen hebat kami.</p>
            </div>
            <div class="row">
                @forelse($logbooksPenelitian as $proposal)
                @php
                    $firstLogbook = $proposal->pelaksanaans->first();
                    $coverPhoto   = $proposal->pelaksanaans->whereNotNull('foto')->first()->foto ?? null;
                @endphp
                <div class="col-lg-4 col-md-6 mb-4 neu-animate-up">
                    <div class="card card-feature h-100" style="cursor: pointer;" data-toggle="modal" data-target="#modalHomeP{{ $proposal->id }}">
                        <div class="logbook-img-container" style="height: 250px; position: relative; overflow: hidden;">
                            @if($coverPhoto)
                                <img src="{{ asset('uploads/' . $coverPhoto) }}" alt="Dokumentasi" class="w-100 h-100 object-cover" style="transition: transform 0.3s ease;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center h-100 text-white">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                            <div style="position: absolute; top: 10px; right: 10px;">
                                <span class="badge badge-dark px-2 py-1"><i class="fas fa-images mr-1"></i>{{ $proposal->pelaksanaans->whereNotNull('foto')->count() }}</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="date-red mb-3">
                                {{ $firstLogbook ? \Carbon\Carbon::parse($firstLogbook->tanggal)->format('M d, Y') : $proposal->tahun }}
                            </div>
                            <h4 class="mb-3" style="font-size: 20px;">
                                {{ $proposal->judul ?? 'Kegiatan Penelitian' }}
                            </h4>
                            <p class="text-muted font-weight-bold small">
                                {{ Str::limit($firstLogbook->uraian ?? '-', 120) }}
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-neu p-4 d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-primary small"><i class="fas fa-user mr-1"></i> {{ $proposal->user->name ?? 'Dosen' }}</span>
                            <span class="badge badge-primary px-3 py-2">RISET</span>
                        </div>
                    </div>
                </div>

                {{-- Modal Galeri --}}
                <div class="modal fade" id="modalHomeP{{ $proposal->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content" style="border-radius: 12px; border: 2px solid #2d2d2d; box-shadow: 8px 8px 0 #2d2d2d;">
                            <div class="modal-header bg-light" style="border-bottom: 2px solid #2d2d2d;">
                                <h5 class="modal-title font-weight-bold">{{ $proposal->judul }}</h5>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <p class="font-weight-bold mb-1">Dosen Pengusul:</p>
                                <p>{{ $proposal->user->name ?? '-' }}</p>
                                <p class="font-weight-bold mb-1 mt-2">Tahun:</p>
                                <p>{{ $proposal->tahun }}</p>
                                <hr style="border-top: 2px dashed #ccc;">
                                <h6 class="font-weight-bold mb-3">Galeri Kegiatan:</h6>
                                <div class="row">
                                    @forelse($proposal->pelaksanaans as $log)
                                        @if($log->foto)
                                        <div class="col-md-6 mb-4">
                                            <a href="javascript:void(0)" onclick="showImageModalHome('{{ asset('uploads/' . $log->foto) }}')" style="cursor: zoom-in;">
                                                <img src="{{ asset('uploads/' . $log->foto) }}" class="img-fluid rounded border mb-2" style="object-fit: cover; height: 200px; width: 100%;" alt="Dokumentasi">
                                            </a>
                                            <div class="text-muted small">
                                                <strong>{{ \Carbon\Carbon::parse($log->tanggal)->format('d M Y') }}</strong><br>
                                                {{ $log->uraian }}
                                            </div>
                                        </div>
                                        @endif
                                    @empty
                                        <div class="col-12 text-center text-muted">Belum ada dokumentasi.</div>
                                    @endforelse
                                </div>
                            </div>
                            <div class="modal-footer bg-light" style="border-top: 2px solid #2d2d2d;">
                                <button type="button" class="btn btn-dark font-weight-bold" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="neu-card p-5 bg-white d-inline-block">
                        <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                        <p class="h5 text-muted italic mb-0">Belum ada data logbook penelitian.</p>
                    </div>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('publik.penelitian') }}" class="btn btn-outline-dark btn-lg font-weight-bold" style="border-width: 2px;">Lihat Semua Penelitian <i class="fas fa-arrow-right ml-2"></i></a>
            </div>
        </div>
    </section>

    {{-- PENGABDIAN --}}
    <section id="pengabdian" class="py-5 bg-white border-top">
        <div class="container py-5">
            <div class="text-center mb-5 neu-animate-up">
                <h2 class="section-title-custom bg-yellow">PENGABDIAN MASYARAKAT</h2>
                <p class="h5 mt-3 text-muted">Kontribusi nyata dosen AMIK Taruna untuk lingkungan sekitar.</p>
            </div>
            <div class="row">
                @forelse($logbooksPengabdian as $proposal)
                @php
                    $firstLogbookPa = $proposal->pelaksanaans->first();
                    $coverPhotoPa   = $proposal->pelaksanaans->whereNotNull('foto')->first()->foto ?? null;
                @endphp
                <div class="col-lg-4 col-md-6 mb-4 neu-animate-up">
                    <div class="card card-feature h-100" style="border-color: var(--neu-yellow) !important; cursor: pointer;" data-toggle="modal" data-target="#modalHomePa{{ $proposal->id }}">
                        <div class="logbook-img-container" style="height: 250px; background: var(--neu-primary-light); position: relative; overflow: hidden;">
                            @if($coverPhotoPa)
                                <img src="{{ asset('uploads/' . $coverPhotoPa) }}" alt="Dokumentasi" class="w-100 h-100 object-cover" style="transition: transform 0.3s ease;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 text-primary">
                                    <i class="fas fa-hands-helping fa-4x"></i>
                                </div>
                            @endif
                            <div style="position: absolute; top: 10px; right: 10px;">
                                <span class="badge badge-dark px-2 py-1"><i class="fas fa-images mr-1"></i>{{ $proposal->pelaksanaans->whereNotNull('foto')->count() }}</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="badge badge-warning mb-3 px-3 py-2 text-dark font-weight-bold">
                                {{ $firstLogbookPa ? \Carbon\Carbon::parse($firstLogbookPa->tanggal)->format('d M Y') : $proposal->tahun }}
                            </div>
                            <h4 class="mb-3" style="font-size: 20px;">
                                {{ $proposal->judul ?? 'Kegiatan Pengabdian' }}
                            </h4>
                            <p class="text-muted font-weight-bold small">
                                {{ Str::limit($firstLogbookPa->uraian ?? '-', 120) }}
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-neu p-4 d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark small"><i class="fas fa-user-tie mr-1"></i> {{ $proposal->user->name ?? 'Dosen' }}</span>
                            <span class="badge badge-dark px-3 py-2">PENGABDIAN</span>
                        </div>
                    </div>
                </div>

                {{-- Modal Galeri --}}
                <div class="modal fade" id="modalHomePa{{ $proposal->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content" style="border-radius: 12px; border: 2px solid #2d2d2d; box-shadow: 8px 8px 0 #2d2d2d;">
                            <div class="modal-header bg-warning" style="border-bottom: 2px solid #2d2d2d;">
                                <h5 class="modal-title font-weight-bold">{{ $proposal->judul }}</h5>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <p class="font-weight-bold mb-1">Dosen Pengusul:</p>
                                <p>{{ $proposal->user->name ?? '-' }}</p>
                                <p class="font-weight-bold mb-1 mt-2">Tahun:</p>
                                <p>{{ $proposal->tahun }}</p>
                                <hr style="border-top: 2px dashed #ccc;">
                                <h6 class="font-weight-bold mb-3">Galeri Kegiatan:</h6>
                                <div class="row">
                                    @forelse($proposal->pelaksanaans as $log)
                                        @if($log->foto)
                                        <div class="col-md-6 mb-4">
                                            <a href="javascript:void(0)" onclick="showImageModalHome('{{ asset('uploads/' . $log->foto) }}')" style="cursor: zoom-in;">
                                                <img src="{{ asset('uploads/' . $log->foto) }}" class="img-fluid rounded border mb-2" style="object-fit: cover; height: 200px; width: 100%;" alt="Dokumentasi">
                                            </a>
                                            <div class="text-muted small">
                                                <strong>{{ \Carbon\Carbon::parse($log->tanggal)->format('d M Y') }}</strong><br>
                                                {{ $log->uraian }}
                                            </div>
                                        </div>
                                        @endif
                                    @empty
                                        <div class="col-12 text-center text-muted">Belum ada dokumentasi.</div>
                                    @endforelse
                                </div>
                            </div>
                            <div class="modal-footer bg-light" style="border-top: 2px solid #2d2d2d;">
                                <button type="button" class="btn btn-dark font-weight-bold" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="neu-card p-5 bg-light d-inline-block">
                        <i class="fas fa-hands-helping fa-4x text-muted mb-3"></i>
                        <p class="h5 text-muted italic mb-0">Belum ada data logbook pengabdian masyarakat.</p>
                    </div>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('publik.pengabdian') }}" class="btn btn-outline-dark btn-lg font-weight-bold" style="border-width: 2px;">Lihat Semua Pengabdian <i class="fas fa-arrow-right ml-2"></i></a>
            </div>
        </div>
    </section>

    {{-- PUBLIKASI --}}
    <section id="publikasi" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5 neu-animate-up">
                <h2 class="section-title-custom">ARSIP PUBLIKASI</h2>
                <p class="h5 mt-3 text-muted">Laporan akhir yang telah disetujui dan siap diunduh.</p>
            </div>
            <div class="card neu-card-table neu-animate-up overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0" id="table-publikasi">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="p-4">JUDUL LAPORAN</th>
                                <th class="p-4">PELAKSANA</th>
                                <th class="p-4 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($publikasi as $item)
                            <tr>
                                <td class="p-4 font-weight-bold h6 text-dark">{{ $item->judul }}</td>
                                <td class="p-4 font-weight-bold">{{ $item->user->name ?? 'N/A' }}</td>
                                <td class="p-4 text-center">
                                    <a href="{{ asset('uploads/' . $item->file_laporan_akhir) }}" class="btn btn-warning shadow-sm btn-sm px-4" target="_blank">
                                        <i class="fas fa-download mr-2"></i> Lihat PDF
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted font-weight-bold h5">Belum ada publikasi laporan akhir.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER / CONTACT --}}
    <footer class="custom-footer py-5">
        <div class="container" id="kontak">
            <div class="row align-items-center mb-5">
                <div class="col-lg-5 mb-5 mb-lg-0 text-center text-lg-left">
                    <h2 class="font-weight-bold mb-4">LPPM AMIK Taruna</h2>
                    <p class="h5 font-weight-normal mb-5 opacity-8">Mendedikasikan diri untuk kemajuan teknologi di Kota Probolinggo melalui riset berkualitas dan implementasi nyata.</p>
                    <div class="d-flex flex-column gap-3">
                        <div class="h6 font-weight-bold"><i class="fas fa-map-marker-alt mr-3 text-primary h4 mb-0"></i> Jl. Raya Leces No. A3, Leces, Probolinggo</div>
                        <div class="h6 font-weight-bold"><i class="fas fa-envelope mr-3 text-primary h4 mb-0"></i> lppm.amik.taruna.probolinggo@gmail.com</div>
                        <div class="h6 font-weight-bold"><i class="fas fa-phone mr-3 text-primary h4 mb-0"></i> Telp. (0335) 681497, Fax. (0335) 680505</div>
                    </div>
                </div>
                <div class="col-lg-7 pl-lg-5">
                    <div class="card neu-card bg-white p-2">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="font-weight-bold mb-4 text-primary">TINGGALKAN PESAN</h3>

                            {{-- Flash Messages --}}
                            @if(session('kontak_success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle mr-2"></i> {{ session('kontak_success') }}
                                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                </div>
                            @endif
                            @if(session('kontak_error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('kontak_error') }}
                                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                </div>
                            @endif

                            <form action="{{ route('kontak.kirim') }}" method="POST" id="formKontak">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <input type="text" name="nama"
                                            class="form-control form-control-lg border-dark font-weight-bold p-4 @error('nama') is-invalid @enderror"
                                            placeholder="Nama Lengkap"
                                            value="{{ old('nama') }}" required>
                                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <input type="email" name="email"
                                            class="form-control form-control-lg border-dark font-weight-bold p-4 @error('email') is-invalid @enderror"
                                            placeholder="Alamat Email"
                                            value="{{ old('email') }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12 mb-4">
                                        <textarea name="pesan" rows="4"
                                            class="form-control form-control-lg border-dark font-weight-bold p-4 @error('pesan') is-invalid @enderror"
                                            placeholder="Tulis pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
                                        @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block py-3 font-weight-bold" id="btnKirimPesan">
                                            KIRIM PESAN SEKARANG <i class="fas fa-paper-plane ml-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="border-dark opacity-1 my-5">
            <div class="text-center font-weight-bold">
                <p class="mb-0 text-dark">&copy; {{ date('Y') }} LPPM AMIK Taruna. Terintegrasi dengan Sistem SI-PEKA.</p>
            </div>
        </div>
    </footer>
</div>

<style>
    /* Additional inline styles for landing life */
    .text-yellow { color: var(--neu-yellow); text-shadow: 2px 2px 0 var(--neu-black); }
    .leading-relaxed { line-height: 1.8 !important; }
    .gap-3 { gap: 1rem; }
    .object-cover { object-fit: cover; }
    .opacity-2 { opacity: 0.2; }
    .opacity-8 { opacity: 0.8; }
    .opacity-9 { opacity: 0.9; }

    .hover-up { transition: all 0.3s ease; }
    .hover-up:hover { transform: translateY(-10px); }

    .bg-light-green { background-color: #e0f2f1; }

    /* Animation for floating telescope/microscope */
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    .neu-float-animate {
        animation: float 4s ease-in-out infinite;
        display: inline-block;
    }

    /* Animation for ticker */
    .neu-ticker-inner {
        display: inline-block;
        animation: ticker 30s linear infinite;
        white-space: nowrap;
    }
    @keyframes ticker {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    @media (max-width: 767px) {
        .display-3 { font-size: 2.5rem !important; }
        .h5 { font-size: 1rem !important; }
    }

    /* Bubble aesthetics */
    .neu-bubble {
        position: absolute;
        background: #ffffff;
        border: 3px solid var(--neu-black);
        border-radius: 50%;
        box-shadow: 4px 4px 0 var(--neu-black);
        z-index: 1;
        animation: floatBubble 5s ease-in-out infinite;
    }
    .bubble-1 { width: 40px; height: 40px; top: -20px; left: -20px; animation-delay: 0.5s; }
    .bubble-2 { width: 60px; height: 60px; top: 30px; right: -30px; animation-delay: 1.2s; }
    .bubble-3 { width: 30px; height: 30px; bottom: 20px; left: -40px; animation-delay: 2.1s; }
    .bubble-4 { width: 50px; height: 50px; bottom: -20px; right: -10px; animation-delay: 0.8s; }
    .bubble-5 { width: 20px; height: 20px; top: -10px; right: 20px; animation-delay: 1.5s; }

    @keyframes floatBubble {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
</style>

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#table-publikasi').DataTable({
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        });
    </script>
@endpush

{{-- Lightbox Custom Overlay --}}
<div id="lightboxOverlay" onclick="closeLightbox()" style="
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.88);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    cursor: zoom-out;
">
    <button onclick="closeLightbox()" style="
        position: absolute;
        top: 18px; right: 24px;
        background: none; border: none;
        color: #fff; font-size: 2.8rem;
        line-height: 1; cursor: pointer;
        text-shadow: 0 0 8px #000;
        z-index: 10000;
    ">&times;</button>
    <img id="lightboxImg" src="" alt="Zoom" onclick="event.stopPropagation()" style="
        max-width: 92vw;
        max-height: 90vh;
        object-fit: contain;
        border: 4px solid #fff;
        border-radius: 10px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.7);
        cursor: default;
    ">
</div>

<script>
    function showImageModalHome(src) {
        document.getElementById('lightboxImg').src = src;
        var overlay = document.getElementById('lightboxOverlay');
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightboxOverlay').style.display = 'none';
        document.getElementById('lightboxImg').src = '';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });
</script>

@endsection
