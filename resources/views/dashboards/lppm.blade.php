@extends('layouts.app')
@section('content')
<section class="section">

    {{-- HEADER --}}
    <div class="section-header neu-animate-pop">
        <h1>Dashboard LPPM</h1>
    </div>


    {{-- WELCOME CARD --}}
    <div class="card neu-animate-up" style="background: var(--neu-primary-light); color: var(--neu-black); border-radius: var(--neu-radius); position:relative; overflow:hidden; border-width: 4px !important; margin-bottom: 30px;">
        <div class="card-body p-5" style="position:relative; z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="display-4 font-weight-bold mb-3" style="text-shadow: 2px 2px 0 var(--neu-yellow);">Halo, {{ auth()->user()->name }}! </h2>
                    <p class="h4 font-weight-bold mb-5 opacity-9 leading-relaxed text-dark">Lakukan validasi dan monitoring proposal dosen. <br> Pastikan kualitas riset dan pengabdian tetap terjaga.</p>
                    <a href="{{ route('lppm.index') }}" class="btn btn-primary btn-lg px-5 py-3 shadow-lg">
                        <i class="fas fa-check-circle mr-2"></i> VALIDASI SEKARANG
                    </a>
                </div>
            </div>
        </div>
        
    </div>

    {{-- FILTER SECTION --}}
    <div class="card neu-animate-up mb-4" style="border-width: 4px !important; border-radius: var(--neu-radius); box-shadow: 4px 4px 0 var(--neu-black);">
        <div class="card-body py-3">
            <form action="{{ route('dashboard') }}" method="GET" class="row align-items-end">
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1"><i class="fas fa-filter mr-1"></i> Jenis Kegiatan</label>
                    <select name="jenis" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 5px;">
                        <option value="">Semua Jenis</option>
                        <option value="penelitian" {{ request('jenis') == 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                        <option value="penmas" {{ request('jenis') == 'penmas' ? 'selected' : '' }}>Pengabdian Masyarakat (Penmas)</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1"><i class="fas fa-calendar-alt mr-1"></i> Tahun Akademik</label>
                    <select name="tahun" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 5px;">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunList as $th)
                            <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1"><i class="fas fa-graduation-cap mr-1"></i> Program Studi</label>
                    <select name="prodi" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 5px;">
                        <option value="">Semua Prodi</option>
                        @foreach($prodiList as $pr)
                            <option value="{{ $pr }}" {{ request('prodi') == $pr ? 'selected' : '' }}>{{ $pr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 text-right">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4" style="height: 42px;">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    @if(request('jenis') || request('tahun') || request('prodi'))
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary font-weight-bold ml-2" style="height: 42px; line-height: 28px;">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- STAT CARDS (WALKING EFFECT) --}}
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Dosen</h4>
                    </div>
                    <div class="card-body">
                        {{ $total_dosen ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Proposal Masuk</h4>
                    </div>
                    <div class="card-body">
                        {{ $proposal_masuk ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Disetujui</h4>
                    </div>
                    <div class="card-body">
                        {{ $disetujui_lppm ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-hourglass-start"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Menunggu</h4>
                    </div>
                    <div class="card-body">
                        {{ $menunggu_validasi ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>




    {{-- SECOND ROW --}}
    <div class="row">
        {{-- QUICK ACTIONS --}}
        <div class="col-lg-4">
            {{-- SELECT ACTIVE KETUA LPPM --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-user-shield mr-2"></i> KETUA LPPM AKTIF</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('lppm.set_active_ketua') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark mb-2">Pilih Ketua LPPM Menjabat:</label>
                            <select name="ketua_lppm_id" class="form-control" style="border: 3px solid var(--neu-black); border-radius: 5px; font-weight: 700; height: auto; padding: 10px;" onchange="this.form.submit()">
                                <option value="">-- Pilih Ketua LPPM --</option>
                                @foreach($users_lppm as $u)
                                    <option value="{{ $u->id }}" {{ $u->id == $active_ketua_lppm_id ? 'selected' : '' }}>
                                        {{ $u->name }} (NUPTK. {{ $u->nidn ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="alert alert-info py-2 px-3 border-dark mb-0 text-small font-weight-bold text-dark" style="border: 2px solid var(--neu-black); background-color: var(--neu-white); box-shadow: 3px 3px 0 var(--neu-black);">
                            <i class="fas fa-info-circle mr-1 text-primary"></i> Nama & NUPTK Ketua LPPM yang dipilih akan otomatis tercetak pada seluruh tanda tangan dokumen (F1, F2, F3, dll).
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-bolt mr-2"></i> AKSI CEPAT</h4>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('lppm.index') }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between font-weight-bold border-0 mb-3 neu-card p-4">
                            <span><i class="fas fa-clipboard-check text-primary mr-3 fa-lg"></i> Validasi Proposal</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                        <a href="{{ route('lppm.laporan.index') }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between font-weight-bold border-0 mb-3 neu-card p-4">
                            <span><i class="fas fa-file-signature text-success mr-3 fa-lg"></i> Verifikasi Laporan</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                        <a href="{{ route('lppm.monitoring.index') }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between font-weight-bold border-0 mb-3 neu-card p-4">
                            <span><i class="fas fa-chart-bar text-info mr-3 fa-lg"></i> Monitoring Riwayat</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                        <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between font-weight-bold border-0 mb-3 neu-card p-4">
                            <span><i class="fas fa-user-shield text-dark mr-3 fa-lg"></i> Kelola User</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                        <a href="{{ route('announcements.index') }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between font-weight-bold border-0 mb-1 neu-card p-4">
                            <span><i class="fas fa-bullhorn text-warning mr-3 fa-lg"></i> Kelola Berita</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATUS PIPELINE --}}
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-stream mr-2"></i> ALUR STATUS PROPOSAL</h4>
                </div>
                <div class="card-body">
                    <div class="alert bg-primary-light border-dark text-dark font-weight-bold p-4 mb-4 neu-card">
                        <div class="d-flex align-items-center">
                            <div class="h2 mb-0 mr-4"><i class="fas fa-lightbulb text-warning"></i></div>
                            <div>
                                <strong class="h5">Ada {{ $count_dikirim ?? 0 }} proposal menunggu validasi Anda!</strong>
                                <p class="mb-0 mt-1 opacity-8">Segera tinjau proposal yang masuk agar proses penelitian dapat berjalan tepat waktu.</p>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive neu-card">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-4">STATUS</th>
                                    <th class="text-center py-4">JUMLAH</th>
                                    <th class="py-4">KETERANGAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-weight-bold text-dark"><i class="fas fa-paper-plane text-info mr-2"></i> DIKIRIM</td>
                                    <td class="text-center font-weight-bold h4 text-dark">{{ $count_dikirim ?? 0 }}</td>
                                    <td>Menunggu review awal LPPM</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold text-dark"><i class="fas fa-check-circle text-success mr-2"></i> DISETUJUI</td>
                                    <td class="text-center font-weight-bold h4 text-dark">{{ $count_disetujui ?? 0 }}</td>
                                    <td>Siap cetak surat tugas</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold text-dark"><i class="fas fa-file-contract text-warning mr-2"></i> SEDANG BERJALAN</td>
                                    <td class="text-center font-weight-bold h4 text-dark">{{ $count_surat_tugas ?? 0 }}</td>
                                    <td>Surat tugas terbit, dalam masa pelaksanaan/pelaporan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-right mt-5">
                        <a href="{{ route('lppm.index') }}" class="btn btn-primary btn-lg px-5 py-3 shadow-lg">
                            MULAI TINJAU SEKARANG <i class="fas fa-chevron-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
