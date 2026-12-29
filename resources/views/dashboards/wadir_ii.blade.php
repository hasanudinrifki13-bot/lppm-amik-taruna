@extends('layouts.app')
@section('content')
<section class="section">

    {{-- HEADER --}}
    <div class="section-header neu-animate-pop">
        <h1><i class="fas fa-coins mr-2"></i> Dashboard Wadir II</h1>
    </div>

    {{-- WELCOME CARD --}}
    <div class="card neu-animate-up" style="background: var(--neu-primary-light); color: var(--neu-black); border-radius: var(--neu-radius); position:relative; overflow:hidden; border-width: 4px !important; margin-bottom: 30px;">
        <div class="card-body p-4" style="position:relative; z-index:2;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="font-weight-bold mb-1">Halo, {{ auth()->user()->name }}! </h3>
                    <p class="mb-3 text-dark opacity-9">Monitor anggaran dan proses persetujuan pendanaan LPPM.</p>
                    <a href="{{ route('wadir_ii.index') }}" class="btn btn-primary btn-sm px-4">
                        <i class="fas fa-money-check-alt mr-2"></i> CEK ANTREAN PERSETUJUAN
                    </a>
                </div>
            </div>
        </div>
        
    </div>

    {{-- STAT CARDS --}}
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning"><i class="fas fa-hourglass-half"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Menunggu Persetujuan</h4></div>
                    <div class="card-body">{{ $menunggu_cair ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success"><i class="fas fa-check-circle"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Sudah Disetujui</h4></div>
                    <div class="card-body">{{ $sudah_cair ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="fas fa-receipt"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Transaksi</h4></div>
                    <div class="card-body">{{ $total_transaksi ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info"><i class="fas fa-calendar-day"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Proses Bulan Ini</h4></div>
                    <div class="card-body">{{ $proses_bulan_ini ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- RING ANGGARAN LPPM --}}
    <div class="card mb-4">
        <div class="card-header" style="background: #1e3a28; color: white; border-radius: var(--neu-radius) var(--neu-radius) 0 0;">
            <div class="d-flex align-items-center justify-content-between w-100 flex-wrap" style="gap: 10px;">
                <h4 class="m-0 text-white">
                    <i class="fas fa-wallet mr-2"></i> Rincian Anggaran LPPM
                </h4>
                <div class="d-flex align-items-center" style="gap: 10px;">
                    {{-- FILTER TAHUN --}}
                    <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center mb-0" style="gap: 8px;">
                        <select name="anggaran_tahun" class="form-control form-control-sm"
                            style="min-width: 110px; border: 2px solid #fff; background: rgba(255,255,255,0.15); color: #fff;"
                            onchange="this.form.submit()">
                            @forelse($daftar_tahun_anggaran ?? [] as $th)
                                <option value="{{ $th }}" {{ ($anggaran_tahun ?? '') == $th ? 'selected' : '' }}
                                    style="color: #000;">Tahun {{ $th }}</option>
                            @empty
                                <option value="">Belum ada data</option>
                            @endforelse
                        </select>
                    </form>
                    <a href="{{ route('wadir_ii.anggaran.index') }}" class="btn btn-sm btn-light font-weight-bold">
                        <i class="fas fa-cog mr-1"></i> Kelola Anggaran
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if(isset($anggaran_lppm) && $anggaran_lppm)
                {{-- Summary row --}}
                <div class="row m-0" style="border-bottom: 2px solid #e9ecef;">
                    <div class="col-md-4 p-4" style="border-right: 1px solid #e9ecef;">
                        <div class="text-muted small mb-1 font-weight-bold text-uppercase">Total Anggaran PT</div>
                        <div class="h4 font-weight-bold text-dark mb-0">Rp {{ number_format($anggaran_lppm->total_anggaran, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-4 p-4" style="border-right: 1px solid #e9ecef;">
                        <div class="text-muted small mb-1 font-weight-bold text-uppercase">Dialokasikan LPPM</div>
                        <div class="h4 font-weight-bold {{ $anggaran_lppm->total_alokasi > $anggaran_lppm->total_anggaran ? 'text-danger' : 'text-success' }} mb-0">
                            Rp {{ number_format($anggaran_lppm->total_alokasi, 0, ',', '.') }}
                        </div>
                        @if($anggaran_lppm->sisa_anggaran > 0)
                            <small class="text-muted">Sisa: Rp {{ number_format($anggaran_lppm->sisa_anggaran, 0, ',', '.') }}</small>
                        @elseif($anggaran_lppm->sisa_anggaran < 0)
                            <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Melebihi anggaran!</small>
                        @endif
                    </div>
                    <div class="col-md-4 p-4">
                        <div class="text-muted small mb-1 font-weight-bold text-uppercase">Total Realisasi / Terpakai</div>
                        <div class="h4 font-weight-bold text-primary mb-0">Rp {{ number_format($anggaran_lppm->total_terpakai, 0, ',', '.') }}</div>
                        <small class="text-muted">{{ $anggaran_lppm->getPersen() }}% dari total anggaran</small>
                    </div>
                </div>

                {{-- Rincian breakdown --}}
                @if($anggaran_lppm->rincian->isNotEmpty())
                    <div class="p-4">
                        <h6 class="font-weight-bold mb-3 text-dark"><i class="fas fa-th-list mr-2"></i>Rincian Alokasi per Kategori:</h6>
                        <div class="row">
                            @foreach($anggaran_lppm->rincian as $r)
                            <div class="col-md-6 mb-3">
                                <div class="p-3" style="border: 2px solid #dee2e6; border-radius: 8px; border-left: 4px solid #4e73df !important;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="font-weight-bold text-dark">{{ $r->nama_rincian }}</span>
                                        <span class="badge badge-pill {{ $r->persen_terpakai > 90 ? 'badge-danger' : ($r->persen_terpakai > 60 ? 'badge-warning' : 'badge-success') }}">
                                            {{ $r->persen_terpakai }}%
                                        </span>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6">
                                            <div class="small text-muted">Alokasi</div>
                                            <div class="font-weight-bold small">Rp {{ number_format($r->jumlah_alokasi, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="small text-muted">Terpakai</div>
                                            <div class="font-weight-bold small {{ $r->jumlah_terpakai > $r->jumlah_alokasi ? 'text-danger' : 'text-success' }}">
                                                Rp {{ number_format($r->jumlah_terpakai, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress" style="height: 8px; border-radius: 4px;">
                                        <div class="progress-bar {{ $r->persen_terpakai > 90 ? 'bg-danger' : ($r->persen_terpakai > 60 ? 'bg-warning' : 'bg-success') }}"
                                            style="width: {{ min($r->persen_terpakai, 100) }}%;"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="p-4">
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            LPPM belum menyusun rincian alokasi untuk tahun {{ $anggaran_lppm->tahun }}.
                        </div>
                    </div>
                @endif
            @else
                <div class="p-4">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        Belum ada data anggaran LPPM.
                        <a href="{{ route('wadir_ii.anggaran.index') }}" class="alert-link">Klik di sini</a> untuk menginput anggaran tahunan.
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        {{-- QUICK ACTIONS --}}
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-bolt mr-2"></i> AKSI CEPAT</h4>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('wadir_ii.index') }}" class="list-group-item list-group-item-action d-flex align-items-center mb-4 neu-card p-4 border-0 bg-white">
                            <div class="neu-stat-icon text-white mr-4" style="width: 60px; height: 60px; background-color: var(--neu-orange) !important;">
                                <i class="fas fa-money-check-alt fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="font-weight-bold mb-1 h5 text-dark">Persetujuan Pendanaan</h6>
                                <p class="small mb-0 opacity-8">Teruskan ke Direktur atau kembalikan ke LPPM.</p>
                            </div>
                            <i class="fas fa-chevron-right ml-auto text-muted"></i>
                        </a>
                        <a href="{{ route('wadir_ii.riwayat') }}" class="list-group-item list-group-item-action d-flex align-items-center mb-4 neu-card p-4 border-0 bg-white">
                            <div class="neu-stat-icon text-white mr-4" style="width: 60px; height: 60px; background-color: var(--neu-blue) !important;">
                                <i class="fas fa-history fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="font-weight-bold mb-1 h5 text-dark">Riwayat Persetujuan</h6>
                                <p class="small mb-0 opacity-8">Rekam jejak semua persetujuan pendanaan.</p>
                            </div>
                            <i class="fas fa-chevron-right ml-auto text-muted"></i>
                        </a>
                        <a href="{{ route('wadir_ii.anggaran.index') }}" class="list-group-item list-group-item-action d-flex align-items-center neu-card p-4 border-0 bg-white">
                            <div class="neu-stat-icon text-white mr-4" style="width: 60px; height: 60px; background-color: var(--neu-green) !important;">
                                <i class="fas fa-wallet fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="font-weight-bold mb-1 h5 text-dark">Anggaran LPPM</h6>
                                <p class="small mb-0 opacity-8">Input & pantau anggaran tahunan LPPM.</p>
                            </div>
                            <i class="fas fa-chevron-right ml-auto text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ANTREAN PENCAIRAN TERBARU --}}
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-exclamation-circle mr-2"></i> ANTREAN PERSETUJUAN TERBARU</h4>
                </div>
                <div class="card-body">
                    @if($antrean_keuangan->isEmpty())
                        <div class="alert alert-success border-dark text-dark font-weight-bold p-4 mb-0 neu-card" style="background: #eafaf1 !important; border: 2.5px solid #0d0d0d !important; box-shadow: 4px 4px 0 #0d0d0d !important;">
                            <div class="d-flex align-items-center">
                                <div class="h2 mb-0 mr-4 text-success"><i class="fas fa-check-circle"></i></div>
                                <div>
                                    <strong class="h5">Semua Persetujuan Selesai!</strong>
                                    <p class="mb-0 mt-1 opacity-8">Tidak ada proposal yang menunggu persetujuan pendanaan saat ini.</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert mb-4 p-3" style="background: #fff8e6; border: 2px solid #ffc107; border-radius: 8px;">
                            <div class="d-flex align-items-center">
                                <div class="h3 mb-0 mr-3 text-warning"><i class="fas fa-bell"></i></div>
                                <div>
                                    <strong>{{ $menunggu_cair }} Proposal Menunggu Persetujuan Wadir II</strong>
                                    <p class="mb-0 small">Pastikan anggaran LPPM mencukupi sebelum meneruskan ke Direktur.</p>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 bg-white">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th class="py-3">Pengusul & Kegiatan</th>
                                        <th class="py-3">Dana PT</th>
                                        <th class="py-3" width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($antrean_keuangan as $item)
                                        <tr>
                                            <td class="p-3">
                                                <span class="font-weight-bold text-dark d-block text-truncate" style="max-width: 250px;">{{ $item->judul }}</span>
                                                <small class="text-muted"><i class="fas fa-user mr-1"></i> {{ $item->user->name }} &bull; {{ ucfirst($item->jenis) }}</small>
                                            </td>
                                            <td class="text-center p-3">
                                                <span class="badge badge-warning font-weight-bold border border-dark px-3 py-2 text-dark shadow-sm">
                                                    Rp {{ number_format($item->dana_pt, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td class="text-center p-3">
                                                <a href="{{ route('wadir_ii.index') }}" class="btn btn-primary btn-sm" style="white-space: nowrap; font-size: 11px;">
                                                    <i class="fas fa-money-check-alt mr-1"></i> Proses
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
