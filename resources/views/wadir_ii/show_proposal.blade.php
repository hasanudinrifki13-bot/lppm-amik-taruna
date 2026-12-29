@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <div class="section-header-back">
            <a href="{{ $proposal->status_pencairan == 'selesai' ? route('wadir_ii.riwayat') : route('wadir_ii.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
        <h1>Detail Proposal & Anggaran</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="{{ route('wadir_ii.index') }}">Direktur</a></div>
            <div class="breadcrumb-item active">Detail Proposal</div>
        </div>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Informasi Utama</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Judul Penelitian</label>
                            <div class="col-sm-12 col-md-7">
                                <p class="form-control-static font-weight-bold text-primary" style="font-size: 1.1rem;">{{ $proposal->judul }}</p>
                            </div>
                        </div>

                        {{-- No. Kerjasama & MOU --}}
                        @if($proposal->no_kerjasama)
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3 text-info">No. Kerjasama</label>
                            <div class="col-sm-12 col-md-7">
                                <div class="alert alert-info py-2 mb-0">
                                    <i class="fas fa-handshake mr-1"></i> <strong>{{ $proposal->no_kerjasama }}</strong>
                                    @if($proposal->file_mou)
                                        <a href="{{ route('berkas.lihat', $proposal->file_mou) }}" target="_blank" class="btn btn-sm btn-outline-info ml-3">
                                            <i class="fas fa-file-alt mr-1"></i> Lihat Dokumen MOU
                                        </a>
                                    @else
                                        <span class="text-muted ml-2 small">(MOU tidak dilampirkan)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Jenis & Tahun Ajaran</label>
                            <div class="col-sm-12 col-md-7">
                                <span class="badge badge-info">{{ ucfirst($proposal->jenis) }}</span>
                                <span class="badge badge-secondary">{{ $proposal->tahun }}</span>
                            </div>
                        </div>

                        @if($proposal->komentar_thread || $proposal->catatan_keuangan)
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3 text-danger">Riwayat Komentar</label>
                            <div class="col-sm-12 col-md-7">
                                <div class="activities" style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                                    @if($proposal->komentar_thread && is_array($proposal->komentar_thread) && count($proposal->komentar_thread) > 0)
                                        @foreach($proposal->komentar_thread as $komentar)
                                            @php
                                                $bgColor = 'bg-secondary';
                                                $icon = 'fa-comment';
                                                if($komentar['pengirim'] == 'LPPM') { $bgColor = 'bg-primary'; $icon = 'fa-users'; }
                                                elseif($komentar['pengirim'] == 'Wadir II') { $bgColor = 'bg-warning'; $icon = 'fa-wallet'; }
                                                elseif($komentar['pengirim'] == 'Direktur') { $bgColor = 'bg-success'; $icon = 'fa-stamp'; }
                                            @endphp
                                            <div class="activity">
                                                <div class="activity-icon {{ $bgColor }} text-white shadow-{{ str_replace('bg-', '', $bgColor) }}" style="width: 35px; height: 35px; line-height: 35px;">
                                                    <i class="fas {{ $icon }}"></i>
                                                </div>
                                                <div class="activity-detail">
                                                    <div class="mb-1">
                                                        <span class="text-job text-{{ str_replace('bg-', '', $bgColor) }}">{{ $komentar['pengirim'] }}</span>
                                                        <span class="bullet"></span>
                                                        <a class="text-job" href="#">{{ \Carbon\Carbon::parse($komentar['waktu'])->diffForHumans() }}</a>
                                                    </div>
                                                    <p class="mb-0" style="font-size: 0.9em;">{{ $komentar['pesan'] }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="activity">
                                            <div class="activity-icon bg-warning text-white shadow-warning" style="width: 35px; height: 35px; line-height: 35px;">
                                                <i class="fas fa-wallet"></i>
                                            </div>
                                            <div class="activity-detail">
                                                <div class="mb-1"><span class="text-job text-warning">Wadir II (Migrasi Data)</span></div>
                                                <p class="mb-0" style="font-size: 0.9em;">{{ $proposal->catatan_keuangan }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                {{-- CARD ANGGARAN --}}
                <div class="card card-warning">
                    <div class="card-header">
                        <h4>Rincian Dana PT</h4>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="text-primary font-weight-bold">Rp {{ number_format($proposal->dana_pt, 0, ',', '.') }}</h3>
                        <hr>
                        <p class="text-muted small mb-0">Status Persetujuan:</p>
                        @if($proposal->status_pencairan == 'selesai')
                            <span class="badge badge-success"><i class="fas fa-check-double"></i> Disetujui Pendanaannya</span>
                        @else
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Menunggu Verifikasi</span>
                        @endif
                    </div>
                </div>

                {{-- CARD GOOGLE DRIVE --}}
                <div class="card card-info">
                    <div class="card-header">
                        <h4>Berkas Google Drive</h4>
                    </div>
                    <div class="card-body">
                        @if($proposal->gdrive_link)
                            <p class="small text-muted mb-3">Klik tombol di bawah untuk meninjau file RAB, kuitansi, atau dokumen pendukung lainnya:</p>
                            <a href="{{ $proposal->gdrive_link }}" target="_blank" class="btn btn-info btn-block shadow-sm">
                                <i class="fab fa-google-drive"></i> Buka Folder Drive
                            </a>
                        @else
                            <div class="alert alert-warning mb-0">
                                <small><i class="fas fa-exclamation-triangle"></i> Pengusul belum melampirkan link Google Drive.</small>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- CARD DOKUMEN PDF --}}
                <div class="card card-danger">
                    <div class="card-header">
                        <h4>Dokumen Sistem (PDF)</h4>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            @if($proposal->jenis == 'penelitian')
                                <a href="{{ route('proposal.cetakF1', $proposal->id) }}" class="list-group-item list-group-item-action border-danger mb-2" target="_blank">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1 text-danger font-weight-bold">Formulir F1</h6>
                                        <small><i class="fas fa-file-pdf"></i> PDF</small>
                                    </div>
                                    <p class="mb-1 small text-muted">Dokumen Usulan & Anggaran</p>
                                </a>
                            @else
                                <a href="{{ route('proposal.cetakF2', $proposal->id) }}" class="list-group-item list-group-item-action border-danger mb-2" target="_blank">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1 text-danger font-weight-bold">Formulir F2</h6>
                                        <small><i class="fas fa-file-pdf"></i> PDF</small>
                                    </div>
                                    <p class="mb-1 small text-muted">Dokumen Usulan & Anggaran</p>
                                </a>
                            @endif

                            {{-- F3 juga penting untuk arsip keuangan --}}
                            <a href="{{ route('proposal.cetakF3', $proposal->id) }}" class="list-group-item list-group-item-action border-warning mb-2" target="_blank">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1 text-warning font-weight-bold">Formulir F3</h6>
                                    <small><i class="fas fa-file-pdf"></i> PDF</small>
                                </div>
                                <p class="mb-1 small text-muted">Pernyataan Bebas Plagiat</p>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- INFORMASI DOSEN --}}
                <div class="card">
                    <div class="card-header">
                        <h4>Profil Pengusul</h4>
                    </div>
                    <div class="card-body p-3">
                        <div class="media">
                            <img class="mr-3 rounded-circle shadow-sm" width="50" src="https://ui-avatars.com/api/?name={{ urlencode($proposal->user->name) }}&background=6777ef&color=fff" alt="avatar">
                            <div class="media-body">
                                <h6 class="media-title mb-0">{{ $proposal->user->name }}</h6>
                                <div class="text-small text-muted font-italic">{{ $proposal->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $proposal->user->nidn }}</div>
                                <div class="text-small text-muted">{{ $proposal->user->prodi ?? 'Program Studi' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .card-header h4 { font-weight: 700 !important; }
    .list-group-item-action:hover { background-color: #f8f9fa; }
    .border-left { border-left: 4px solid !important; }
</style>
@endsection
