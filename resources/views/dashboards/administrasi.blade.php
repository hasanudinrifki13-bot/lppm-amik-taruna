@extends('layouts.app')
@section('content')
<section class="section">

    {{-- HEADER --}}
    <div class="section-header neu-animate-pop">
        <h1><i class="fas fa-file-contract mr-2"></i> Dashboard Administrasi</h1>
    </div>

    {{-- WELCOME CARD --}}
    <div class="card neu-animate-up" style="background: var(--neu-primary-light); color: var(--neu-black); border-radius: var(--neu-radius); position:relative; overflow:hidden; border-width: 4px !important;">
        <div class="card-body p-5" style="position:relative; z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="display-4 font-weight-bold mb-3" style="text-shadow: 2px 2px 0 var(--neu-yellow);">Halo, {{ auth()->user()->name }}! </h2>
                    <p class="h4 font-weight-bold mb-5 opacity-9 leading-relaxed text-dark">Kelola antrean surat tugas dan administrasi proposal. <br> Pastikan setiap dokumen diterbitkan tepat waktu.</p>
                    <a href="{{ route('admin.surat.index') }}" class="btn btn-warning btn-lg px-5 py-3 shadow-lg">
                        <i class="fas fa-envelope-open-text mr-2"></i> LIHAT ANTREAN SURAT
                    </a>
                </div>
            </div>
        </div>
        
    </div>

    {{-- STAT CARDS (WALKING EFFECT) --}}
    <div class="row mb-4 mt-4">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-inbox"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Antrean Surat</h4>
                    </div>
                    <div class="card-body">
                        {{ $antrean_surat ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-file-export"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Surat Terbit</h4>
                    </div>
                    <div class="card-body">
                        {{ $surat_terbit ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total User</h4>
                    </div>
                    <div class="card-body">
                        {{ $total_user ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Pengajuan</h4>
                    </div>
                    <div class="card-body">
                        {{ $total_pengajuan ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- TUGAS UTAMA --}}
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-clipboard-list mr-2"></i> TUGAS UTAMA</h4>
                </div>
                <div class="card-body">
                    <div class="alert bg-info-light border-dark text-dark font-weight-bold p-4 mb-4 neu-card">
                        <div class="d-flex align-items-center">
                            <div class="h2 mb-0 mr-4 text-info"><i class="fas fa-exclamation-circle"></i></div>
                            <div>
                                <strong class="h5">{{ $antrean_surat }} SURAT TUGAS MENUNGGU!</strong>
                                <p class="mb-0 mt-1 opacity-8">Segera siapkan draf surat tugas untuk proposal yang telah di-ACC LPPM.</p>
                            </div>
                        </div>
                    </div>

                    <div class="list-group">
                        @forelse($list_antrean as $item)
                        <div class="list-group-item mb-3 neu-card p-4 bg-white border-dark" style="border-width: 3px !important; border-radius: 8px !important; box-shadow: 5px 5px 0px #000 !important; margin-bottom: 15px !important;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge badge-info text-uppercase font-weight-bold px-2 py-1" style="border: 2px solid #000; box-shadow: 2px 2px 0px #000;">
                                    {{ $item->jenis == 'penelitian' ? 'Penelitian' : 'Pengabdian' }}
                                </span>
                                <span class="badge badge-warning font-weight-bold text-dark px-2 py-1" style="border: 2px solid #000; box-shadow: 2px 2px 0px #000;">
                                    ACC LPPM
                                </span>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-2" style="font-size: 11pt; line-height: 1.4;">
                                {{ $item->judul }}
                            </h5>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-dark" style="border-width: 1px !important;">
                                <div class="text-dark small">
                                    <i class="fas fa-user-circle mr-1"></i> <strong>{{ $item->user->name }}</strong>
                                </div>
                                <div class="text-muted small">
                                    <i class="far fa-clock mr-1"></i> {{ $item->updated_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                            <p class="font-weight-bold">Semua surat tugas telah terbit!</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="text-right mt-4">
                        <a href="{{ route('admin.surat.index') }}" class="btn btn-primary btn-block py-3 font-weight-bold">
                            PROSES SEMUA SURAT TUGAS <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-bolt mr-2"></i> AKSI CEPAT</h4>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-6 mb-4">
                            <a href="{{ route('admin.surat.index') }}" class="text-decoration-none">
                                <div class="neu-card p-5 hover-up bg-white">
                                    <i class="fas fa-mail-bulk fa-4x text-primary mb-3"></i>
                                    <div class="font-weight-bold h5 text-dark">ANTREAN</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 mb-4">
                            <a href="{{ route('users.index') }}" class="text-decoration-none">
                                <div class="neu-card p-5 hover-up bg-white">
                                    <i class="fas fa-user-cog fa-4x text-info mb-3"></i>
                                    <div class="font-weight-bold h5 text-dark">KELOLA USER</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="neu-card p-4 bg-light mt-3 border-dark" style="border-width: 2px !important; border-style: dashed !important;">
                        <h6 class="font-weight-bold mb-3 h5 text-dark"><i class="fas fa-book-reader mr-2"></i> PANDUAN:</h6>
                        <ul class="list-unstyled mb-0 h6">
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success mr-3"></i> <span>Pantau proposal berstatus <strong>ACC LPPM</strong></span></li>
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success mr-3"></i> <span>Buat & cetak <strong>Surat Tugas</strong> resmi</span></li>
                            <li class="mb-0 d-flex align-items-center"><i class="fas fa-check-circle text-success mr-3"></i> <span>Update status ke <strong>Selesai</strong> di sistem</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
