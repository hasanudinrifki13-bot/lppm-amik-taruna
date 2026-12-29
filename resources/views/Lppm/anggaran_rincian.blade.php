@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-chart-pie mr-2"></i>Rincian Anggaran LPPM</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Rincian Anggaran</div>
        </div>
    </div>

    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible show fade">
                <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>
                {{ session('error') }}</div>
            </div>
        @endif

        {{-- FILTER TAHUN --}}
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-filter mr-2"></i>Pilih Tahun Anggaran</h4>
            </div>
            <div class="card-body">
                @if($daftarAnggaran->isEmpty())
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Belum ada anggaran yang diinput oleh Wadir II. Hubungi Wadir II untuk menginput total anggaran tahun ini terlebih dahulu.
                    </div>
                @else
                    <form method="GET" action="{{ route('lppm.anggaran.index') }}" class="d-flex align-items-center" style="gap: 15px;">
                        <select name="tahun" class="form-control" style="max-width: 200px;" onchange="this.form.submit()">
                            @foreach($daftarAnggaran as $a)
                                <option value="{{ $a->tahun }}" {{ $tahunDipilih == $a->tahun ? 'selected' : '' }}>
                                    Tahun {{ $a->tahun }} — {{ ucfirst($a->status) }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Tampilkan</button>
                    </form>
                @endif
            </div>
        </div>

        @if($anggaran)
        {{-- INFO ANGGARAN --}}
        <div class="row">
            <div class="col-md-4">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Total Anggaran (Wadir II)</h4></div>
                        <div class="card-body">Rp {{ number_format($anggaran->total_anggaran, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-statistic-1">
                    <div class="card-icon {{ $anggaran->total_alokasi > $anggaran->total_anggaran ? 'bg-danger' : 'bg-success' }}">
                        <i class="fas fa-list-ul"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Total Dialokasikan</h4></div>
                        <div class="card-body">Rp {{ number_format($anggaran->total_alokasi, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-statistic-1">
                    <div class="card-icon {{ $anggaran->sisa_anggaran < 0 ? 'bg-danger' : 'bg-warning' }}"><i class="fas fa-piggy-bank"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Sisa Belum Dialokasikan</h4></div>
                        <div class="card-body">Rp {{ number_format($anggaran->sisa_anggaran, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATUS ANGGARAN --}}
        <div class="alert {{ $anggaran->status === 'disahkan' ? 'alert-success' : ($anggaran->status === 'diverifikasi' ? 'alert-warning' : 'alert-info') }} mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Status Anggaran {{ $anggaran->tahun }}:</strong>
                    {!! $anggaran->status_label !!}
                    @if($anggaran->status === 'draft')
                        — Silakan tambahkan rincian alokasi anggaran di bawah ini, kemudian Wadir II akan melakukan cross-check.
                    @elseif($anggaran->status === 'rincian_disusun')
                        — Rincian sudah disusun. Menunggu verifikasi dari Wadir II.
                    @elseif($anggaran->status === 'diverifikasi')
                        — Sudah diverifikasi Wadir II. Menunggu pengesahan Direktur.
                    @elseif($anggaran->status === 'disahkan')
                        — Anggaran sudah disahkan oleh Direktur. Rincian tidak dapat diubah lagi.
                        @if($anggaran->ratifiedBy)
                            Disahkan oleh <strong>{{ $anggaran->ratifiedBy->name }}</strong>
                            pada {{ $anggaran->ratified_at?->format('d M Y H:i') }}.
                        @endif
                    @endif
                </div>
            </div>
        </div>

        @if($anggaran->total_alokasi > $anggaran->total_anggaran)
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <strong>Peringatan:</strong> Total alokasi melebihi total anggaran sebesar
                <strong>Rp {{ number_format($anggaran->total_alokasi - $anggaran->total_anggaran, 0, ',', '.') }}</strong>.
                Harap sesuaikan rincian!
            </div>
        @endif

        {{-- TABEL RINCIAN (Read-Only untuk LPPM) --}}
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-th-list mr-2"></i>Rincian Alokasi Anggaran {{ $anggaran->tahun }}</h4>
                <div class="card-header-action">
                    <span class="badge badge-secondary"><i class="fas fa-lock mr-1"></i> Hanya dapat dilihat</span>
                </div>
            </div>
            <div class="card-body">
                @if($anggaran->rincian->isEmpty())
                    <div class="text-center p-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Belum ada rincian anggaran untuk tahun ini. Pemetaan rincian dilakukan oleh Wadir II.
                    </div>
                @else
                    @foreach($anggaran->rincian as $r)
                    <div class="card mb-3 border" style="border-left: 4px solid #4e73df !important;">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="font-weight-bold mb-0">{{ $r->nama_rincian }}</h6>
                                    @if($r->keterangan)
                                        <small class="text-muted">{{ $r->keterangan }}</small>
                                    @endif
                                </div>
                                
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <small class="text-muted">Alokasi:</small><br>
                                    <strong>Rp {{ number_format($r->jumlah_alokasi, 0, ',', '.') }}</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Terpakai / Realisasi:</small><br>
                                    <strong class="{{ $r->jumlah_terpakai > $r->jumlah_alokasi ? 'text-danger' : 'text-success' }}">
                                        Rp {{ number_format($r->jumlah_terpakai, 0, ',', '.') }}
                                    </strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Sisa:</small><br>
                                    <strong class="{{ $r->sisa < 0 ? 'text-danger' : '' }}">
                                        Rp {{ number_format($r->sisa, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>

                            <div class="progress" style="height: 22px; border-radius: 5px;">
                                <div class="progress-bar {{ $r->persen_terpakai > 90 ? 'bg-danger' : ($r->persen_terpakai > 60 ? 'bg-warning' : 'bg-success') }}"
                                    style="width: {{ min($r->persen_terpakai, 100) }}%; transition: width 0.5s;"
                                    role="progressbar">
                                    {{ $r->persen_terpakai }}% Terpakai
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                Pilih tahun anggaran di atas untuk melihat rincian.
            </div>
        @endif
    </div>
</section>

@endsection


