@extends('layouts.app')
@section('content')
<section class="section">

    {{-- ===== HEADER ===== --}}
    <div class="section-header neu-animate-pop">
        <h1>
            <i class="fas fa-chart-line mr-2"></i>
            Dashboard
            @if(auth()->user()->role == 'direktur')
                Direktur
            @elseif(auth()->user()->role == 'kaprodi')
                Ketua Program Studi (Kaprodi)
            @elseif(auth()->user()->role == 'ppm')
                Pusat Penjaminan Mutu (PPM)
            @else
                Monitoring
            @endif
        </h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible show fade neu-animate-pop mb-4" style="border: 3px solid var(--neu-black); border-radius: var(--neu-radius); box-shadow: 4px 4px 0 var(--neu-black);">
            <div class="alert-body text-dark font-weight-bold">
                <button class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fas fa-check-circle mr-2 text-success"></i> {{ session('success') }}
            </div>
        </div>
    @endif


    {{-- ===== WELCOME CARD ===== --}}
    <div class="card neu-animate-up" style="background: var(--neu-primary-light); color: var(--neu-black); border-radius: var(--neu-radius); position:relative; overflow:hidden; border-width: 4px !important; margin-bottom: 30px;">
        <div class="card-body p-5" style="position:relative; z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="display-4 font-weight-bold mb-3" style="text-shadow: 2px 2px 0 var(--neu-yellow);">
                        Halo, {{ auth()->user()->name }}! 
                    </h2>
                    <p class="h5 font-weight-bold mb-4 text-dark">
                        @if(auth()->user()->role == 'direktur')
                            Pantau seluruh kegiatan riset dan pengabdian dosen di AMIK Taruna.<br>
                            Laporan lengkap tersedia di menu Arsip LPPM.
                        @elseif(auth()->user()->role == 'kaprodi')
                            Monitor dan evaluasi kegiatan penelitian &amp; pengabdian dosen Program Studi {{ auth()->user()->prodi ?? '' }}.<br>
                            Akses arsip lengkap untuk pemantauan usulan dan laporan akhir.
                        @else
                            Monitor dan evaluasi mutu kegiatan penelitian &amp; pengabdian dosen.<br>
                            Akses arsip lengkap untuk memastikan standar kualitas terpenuhi.
                        @endif
                    </p>
                    <a href="{{ route('arsip.index') }}" class="btn btn-primary btn-lg px-5 py-3 shadow-lg">
                        <i class="fas fa-archive mr-2"></i> LIHAT ARSIP LPPM
                    </a>
                    @if(auth()->user()->role == 'direktur')
                        <a href="{{ route('direktur.pengesahan') }}" class="btn btn-warning btn-lg px-5 py-3 shadow-lg ml-2">
                            <i class="fas fa-stamp mr-2"></i> PENGESAHAN PENDANAAN
                            @php
                                $menungguPengesahan = \App\Models\Proposal::whereIn('status_keuangan', ['menunggu_direktur', 'relokasi_disetujui_lppm'])->where('dana_pt', '>', 0)->count();
                            @endphp
                            @if($menungguPengesahan > 0)
                                <span class="badge badge-danger ml-1">{{ $menungguPengesahan }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
    </div>

    {{-- FILTER SECTION --}}
    <div class="card neu-animate-up mb-4" style="border-width: 4px !important; border-radius: var(--neu-radius); box-shadow: 4px 4px 0 var(--neu-black);">
        <div class="card-body py-3">
            <form action="{{ route('dashboard') }}" method="GET" class="row align-items-end">

                {{-- Jenis Kegiatan --}}
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1"><i class="fas fa-filter mr-1"></i> Jenis Kegiatan</label>
                    <select name="jenis" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 5px;">
                        <option value="">Semua Jenis</option>
                        <option value="penelitian" {{ request('jenis') == 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                        <option value="penmas" {{ request('jenis') == 'penmas' ? 'selected' : '' }}>Pengabdian Masyarakat</option>
                    </select>
                </div>

                {{-- Tahun Akademik --}}
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="font-weight-bold text-dark mb-1"><i class="fas fa-calendar-alt mr-1"></i> Tahun Akademik</label>
                    <select name="tahun" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 5px;">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunList as $th)
                            <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                @if(auth()->user()->role === 'kaprodi')
                    {{-- KAPRODI: Prodi dikunci (hanya bisa lihat prodi sendiri) --}}
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="font-weight-bold text-dark mb-1"><i class="fas fa-graduation-cap mr-1"></i> Program Studi</label>
                        <div class="form-control d-flex align-items-center"
                             style="background:#f0f0f0; border:2px solid var(--neu-black); border-radius:5px; height:42px; cursor:not-allowed; overflow:hidden; white-space:nowrap;">
                            <i class="fas fa-lock text-muted mr-1 small"></i>
                            <span class="font-weight-bold text-truncate" style="font-size:13px;">{{ $kaprodiBASEProdi ?? auth()->user()->prodi }}</span>
                        </div>
                    </div>

                    @if(isset($kelasList) && $kelasList->count() > 1)
                        {{-- Sub-filter Kelas (Sistem Informasi A / Sistem Informasi B) --}}
                        <div class="col-md-2 mb-2 mb-md-0">
                            <label class="font-weight-bold text-dark mb-1"><i class="fas fa-users mr-1"></i> Kelas</label>
                            <select name="kelas" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 5px;">
                                <option value="">Semua Kelas</option>
                                @foreach($kelasList as $kls)
                                    <option value="{{ $kls }}" {{ request('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 text-right">
                    @else
                        <div class="col-md-4 text-right">
                    @endif
                            <button type="submit" class="btn btn-primary font-weight-bold px-4" style="height:42px;">
                                <i class="fas fa-search mr-1"></i> Filter
                            </button>
                            @if(request('jenis') || request('tahun') || request('kelas'))
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary font-weight-bold ml-2" style="height:42px; line-height:28px;">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif
                        </div>

                @else
                    {{-- DIREKTUR / PPM: filter prodi bebas --}}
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
                        <button type="submit" class="btn btn-primary font-weight-bold px-4" style="height:42px;">
                            <i class="fas fa-search mr-1"></i> Filter
                        </button>
                        @if(request('jenis') || request('tahun') || request('prodi'))
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary font-weight-bold ml-2" style="height:42px; line-height:28px;">
                                <i class="fas fa-undo mr-1"></i> Reset
                            </a>
                        @endif
                    </div>
                @endif

            </form>
        </div>
    </div>


    {{-- ===== STAT CARDS BARIS 1: UTAMA ===== --}}
    <div class="row mb-3">
        {{-- Total Proposal --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Proposal</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_total ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Penelitian --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Penelitian</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_penelitian ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Pengabdian --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Pengabdian</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_pengabdian ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Disetujui --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Disetujui</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_disetujui ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Ditolak --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Ditolak</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_ditolak ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Ada MOU --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Surat MOU</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_ada_mou ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== STAT CARDS BARIS 2: PIPELINE STATUS ===== --}}
    <div class="row mb-4">
        {{-- Total Dosen Aktif --}}
        <div class="col-6 col-md-3 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Dosen Aktif</h4>
                    </div>
                    <div class="card-body">
                        {{ $total_dosen ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Sedang Berjalan --}}
        <div class="col-6 col-md-3 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-running"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Sedang Berjalan</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_berjalan ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Menunggu Proses --}}
        <div class="col-6 col-md-3 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Menunggu Proses</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_pending ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
        {{-- Selesai --}}
        <div class="col-6 col-md-3 mb-3">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-flag-checkered"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Selesai</h4>
                    </div>
                    <div class="card-body">
                        {{ $stat_selesai ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== MAIN CONTENT: BARIS BAWAH ===== --}}
    <div class="row">
        {{-- KIRI: GRAFIK PROPORSI + QUICK LINK --}}
        <div class="col-lg-4 mb-4">

            {{-- PROPORSI JENIS --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-chart-pie mr-2"></i> Proporsi Kegiatan</h4>
                </div>
                <div class="card-body">
                    @php
                        $total = ($stat_total ?? 0) > 0 ? $stat_total : 1;
                        $pctPenelitian = ($stat_total ?? 0) > 0 ? round(($stat_penelitian ?? 0) / $total * 100) : 0;
                        $pctPengabdian = ($stat_total ?? 0) > 0 ? 100 - $pctPenelitian : 0;
                        $pctDisetujui = ($stat_total ?? 0) > 0 ? round(($stat_disetujui ?? 0) / $total * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="font-weight-bold small"><i class="fas fa-flask text-primary mr-1"></i> Penelitian</span>
                            <span class="font-weight-bold small">{{ $stat_penelitian ?? 0 }} ({{ $pctPenelitian }}%)</span>
                        </div>
                        <div class="progress" style="height: 18px; border: 2px solid var(--neu-black); border-radius: 5px;">
                            <div class="progress-bar bg-primary" style="width: {{ $pctPenelitian }}%; font-size:11px; font-weight:bold;">{{ $pctPenelitian }}%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="font-weight-bold small"><i class="fas fa-hands-helping text-success mr-1"></i> Pengabdian</span>
                            <span class="font-weight-bold small">{{ $stat_pengabdian ?? 0 }} ({{ $pctPengabdian }}%)</span>
                        </div>
                        <div class="progress" style="height: 18px; border: 2px solid var(--neu-black); border-radius: 5px;">
                            <div class="progress-bar bg-success" style="width: {{ $pctPengabdian }}%; font-size:11px; font-weight:bold;">{{ $pctPengabdian }}%</div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="font-weight-bold small"><i class="fas fa-check-circle text-success mr-1"></i> Disetujui</span>
                            <span class="font-weight-bold small">{{ $pctDisetujui }}%</span>
                        </div>
                        <div class="progress" style="height: 18px; border: 2px solid var(--neu-black); border-radius: 5px;">
                            <div class="progress-bar" style="width: {{ $pctDisetujui }}%; background:#28a745; font-size:11px; font-weight:bold;">
                                {{ $pctDisetujui }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->role == 'direktur')
                {{-- SETTING DIREKTUR AKTIF --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4><i class="fas fa-user-shield mr-2"></i> Pengaturan Direktur</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('direktur.set_active_direktur') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark mb-2">Pilih Direktur Menjabat:</label>
                                <select name="direktur_id" class="form-control text-dark font-weight-bold" style="border: 3px solid var(--neu-black); border-radius: 5px; font-weight: 700; height: auto; padding: 10px;" onchange="this.form.submit()">
                                    <option value="">-- Pilih Direktur --</option>
                                    @foreach($users_direktur as $u)
                                        <option value="{{ $u->id }}" {{ $u->id == $active_direktur_id ? 'selected' : '' }}>
                                            {{ $u->name }} (NUPTK. {{ $u->nidn ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="alert alert-info py-2 px-3 border-dark mb-0 text-small font-weight-bold text-dark" style="border: 2px solid var(--neu-black); background-color: var(--neu-white); box-shadow: 3px 3px 0 var(--neu-black);">
                                <i class="fas fa-info-circle mr-1 text-primary"></i> Nama & NUPTK Direktur yang dipilih akan otomatis tercetak pada seluruh tanda tangan bukti pencairan.
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- QUICK ACTIONS --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-bolt mr-2"></i> Akses Cepat</h4>
                </div>
                <div class="card-body p-3">
                    <a href="{{ route('arsip.index') }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between font-weight-bold border-0 mb-2 neu-card p-3">
                        <span><i class="fas fa-archive text-primary mr-3 fa-lg"></i> Arsip LPPM</span>
                        <i class="fas fa-chevron-right small"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- KANAN: TABEL 5 PROPOSAL TERBARU --}}
        <div class="col-lg-8 mb-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-clock mr-2"></i> 5 Proposal Terbaru</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: #f5f5f5; border-bottom: 2px solid var(--neu-black);">
                                <tr>
                                    <th style="font-size:11px; font-weight:800; text-transform:uppercase; padding:12px 14px;">Dosen</th>
                                    <th style="font-size:11px; font-weight:800; text-transform:uppercase; padding:12px 14px;">Judul</th>
                                    <th style="font-size:11px; font-weight:800; text-transform:uppercase; padding:12px 14px; text-align:center;">Jenis</th>
                                    <th style="font-size:11px; font-weight:800; text-transform:uppercase; padding:12px 14px; text-align:center;">Status</th>
                                    <th style="font-size:11px; font-weight:800; text-transform:uppercase; padding:12px 14px; text-align:center;">MOU</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proposal_terbaru ?? [] as $p)
                                <tr>
                                    <td style="padding:10px 14px; vertical-align:middle;">
                                        <span class="font-weight-bold" style="font-size:13px;">{{ $p->user->name ?? '-' }}</span><br>
                                        <small class="text-muted">{{ $p->tahun }}</small>
                                    </td>
                                    <td style="padding:10px 14px; vertical-align:middle; max-width:200px;">
                                        <span style="font-size:12px; font-weight:600;">{{ Str::limit($p->judul, 45) }}</span>
                                    </td>
                                    <td style="padding:10px 14px; vertical-align:middle; text-align:center;">
                                        @if($p->jenis == 'penelitian')
                                            <span class="badge" style="background:var(--neu-blue); color:#fff; border:2px solid var(--neu-black); font-weight:bold; font-size:10px;">Penelitian</span>
                                        @else
                                            <span class="badge" style="background:var(--neu-green); color:var(--neu-black); border:2px solid var(--neu-black); font-weight:bold; font-size:10px;">Pengabdian</span>
                                        @endif
                                    </td>
                                    <td style="padding:10px 14px; vertical-align:middle; text-align:center;">
                                        @if($p->status == 'disetujui')
                                            <span class="badge" style="background:#28a745; color:#fff; border:2px solid var(--neu-black); font-size:10px;">Disetujui</span>
                                        @elseif($p->status == 'ditolak')
                                            <span class="badge" style="background:var(--neu-red); color:#fff; border:2px solid var(--neu-black); font-size:10px;">Ditolak</span>
                                        @elseif($p->status == 'revisi')
                                            <span class="badge" style="background:var(--neu-orange); color:var(--neu-black); border:2px solid var(--neu-black); font-size:10px;">Revisi</span>
                                        @else
                                            <span class="badge" style="background:var(--neu-yellow); color:var(--neu-black); border:2px solid var(--neu-black); font-size:10px;">Pending</span>
                                        @endif
                                    </td>
                                    <td style="padding:10px 14px; vertical-align:middle; text-align:center;">
                                        @if($p->file_mou)
                                            <span title="Ada Surat MOU" style="color: var(--neu-orange); font-size:18px;">
                                                <i class="fas fa-paperclip"></i>
                                            </span>
                                        @else
                                            <span style="color:#ccc; font-size:15px;"><i class="fas fa-minus"></i></span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted font-italic">Belum ada proposal tercatat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-right p-3" style="border-top: 2px solid #eee;">
                        <a href="{{ route('arsip.index') }}" class="btn btn-primary btn-sm px-4 font-weight-bold">
                            Lihat Semua Arsip <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
