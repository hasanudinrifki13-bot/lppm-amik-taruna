@extends('layouts.app')
@section('content')
<section class="section">

    {{-- HEADER --}}
    <div class="section-header neu-animate-pop">
        <h1><i class="fas fa-graduation-cap mr-2"></i> Dashboard Mahasiswa</h1>
    </div>

    {{-- WELCOME CARD --}}
    <div class="card neu-animate-up" style="background: var(--neu-primary-light); color: var(--neu-black); border-radius: var(--neu-radius); position:relative; overflow:hidden; border-width: 4px !important;">
        <div class="card-body p-5" style="position:relative; z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="display-4 font-weight-bold mb-3" style="text-shadow: 2px 2px 0 var(--neu-yellow);">Halo, {{ auth()->user()->name }}! </h2>
                    <p class="h4 font-weight-bold mb-5 opacity-9 leading-relaxed text-dark">Kelola proposal penelitian dan pengabdian masyarakat Anda. <br> Pantau status pengajuan secara real-time.</p>
                    <div class="d-flex flex-wrap gap-4">
                        <a href="{{ route('proposal.create') }}" class="btn btn-warning btn-lg px-5 py-3 mr-4">
                            <i class="fas fa-plus-circle mr-2"></i> PENGAJUAN BARU
                        </a>
                        <a href="{{ route('proposal.index') }}" class="btn btn-light btn-lg px-5 py-3 shadow-lg">
                            <i class="fas fa-history mr-2"></i> LIHAT RIWAYAT
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    {{-- STAT CARDS (WALKING EFFECT) --}}
    <div class="row mb-4 mt-4">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Proposal</h4>
                    </div>
                    <div class="card-body">
                        {{ $total_proposal ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Disetujui</h4>
                    </div>
                    <div class="card-body">
                        {{ $disetujui ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Sedang Review</h4>
                    </div>
                    <div class="card-body">
                        {{ $sedang_review ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Laporan Akhir</h4>
                    </div>
                    <div class="card-body">
                        {{ $laporan_akhir ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- PANDUAN --}}
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-info-circle mr-2"></i> PANDUAN PENGAJUAN</h4>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex align-items-center p-4 border-0 mb-3 neu-card bg-white">
                            <div class="badge badge-primary mr-3 p-3 h4 mb-0 border-dark" style="border: 2px solid #000;">1</div>
                            <div>
                                <h6 class="font-weight-bold mb-1 h5 text-dark">Buat Proposal</h6>
                                <p class="small mb-0 opacity-8">Lengkapi formulir pengajuan penelitian atau pengabdian.</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center p-4 border-0 mb-3 neu-card bg-white">
                            <div class="badge badge-primary mr-3 p-3 h4 mb-0 border-dark" style="border: 2px solid #000;">2</div>
                            <div>
                                <h6 class="font-weight-bold mb-1 h5 text-dark">Review LPPM</h6>
                                <p class="small mb-0 opacity-8">Proses validasi dokumen oleh pihak LPPM.</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center p-4 border-0 mb-1 neu-card bg-white">
                            <div class="badge badge-primary mr-3 p-3 h4 mb-0 border-dark" style="border: 2px solid #000;">3</div>
                            <div>
                                <h6 class="font-weight-bold mb-1 h5 text-dark">Pelaksanaan</h6>
                                <p class="small mb-0 opacity-8">Setelah disetujui, laksanakan kegiatan sesuai jadwal.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-bolt mr-2"></i> AKSI CEPAT</h4>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-4 mb-4">
                            <a href="{{ route('proposal.create') }}" class="text-decoration-none">
                                <div class="neu-card p-4 hover-up bg-white">
                                    <i class="fas fa-file-medical fa-3x text-primary mb-3"></i>
                                    <div class="font-weight-bold small text-dark">PENGAJUAN</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-4 mb-4">
                            <a href="{{ route('proposal.index') }}" class="text-decoration-none">
                                <div class="neu-card p-4 hover-up bg-white">
                                    <i class="fas fa-folder-open fa-3x text-info mb-3"></i>
                                    <div class="font-weight-bold small text-dark">RIWAYAT</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-4 mb-4">
                            <a href="{{ route('dosen.pelaksanaan.index') }}" class="text-decoration-none">
                                <div class="neu-card p-4 hover-up bg-white">
                                    <i class="fas fa-tasks fa-3x text-success mb-3"></i>
                                    <div class="font-weight-bold small text-dark">KEGIATAN</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="alert bg-warning-light border-dark text-dark font-weight-bold p-4 neu-card">
                        <div class="d-flex align-items-center">
                            <div class="h2 mb-0 mr-4 text-warning"><i class="fas fa-exclamation-triangle"></i></div>
                            <div>
                                <strong class="h5">PENGINGAT PENTING!</strong>
                                <p class="mb-0 mt-1 opacity-8">Jangan lupa untuk mengunggah laporan kemajuan dan laporan akhir tepat waktu agar pencairan dana tidak terhambat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
