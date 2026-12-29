@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-stamp mr-2"></i>Pengesahan Anggaran LPPM</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Pengesahan Anggaran</div>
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

        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-list mr-2"></i>Daftar Anggaran LPPM</h4>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    Anggaran yang sudah diverifikasi oleh Wadir II siap untuk disahkan. Anggaran berstatus "Draft" atau "Rincian Disusun" belum dapat disahkan.
                </p>
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-anggaran-direktur">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tahun</th>
                                <th class="text-right">Total Anggaran</th>
                                <th class="text-right">Total Dialokasikan LPPM</th>
                                <th class="text-center">Status</th>
                                <th>Diinput Wadir II</th>
                                <th>Diverifikasi Wadir II</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($anggaran as $idx => $a)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong class="text-primary">{{ $a->tahun }}</strong></td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($a->total_anggaran, 0, ',', '.') }}</td>
                                <td class="text-right">
                                    Rp {{ number_format($a->total_alokasi, 0, ',', '.') }}
                                    @if($a->rincian->count() > 0)
                                        <br><small class="text-muted">({{ $a->rincian->count() }} rincian)</small>
                                    @endif
                                </td>
                                <td class="text-center">{!! $a->status_label !!}</td>
                                <td>
                                    {{ $a->createdBy?->name ?? '-' }}<br>
                                    <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
                                </td>
                                <td>
                                    @if($a->verifiedBy)
                                        {{ $a->verifiedBy->name }}<br>
                                        <small class="text-muted">{{ $a->verified_at?->format('d M Y H:i') }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Lihat Rincian --}}
                                    <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalRincian{{ $a->id }}">
                                        <i class="fas fa-eye mr-1"></i> Rincian
                                    </button>

                                    {{-- Sahkan (hanya jika diverifikasi) --}}
                                    @if($a->status === 'diverifikasi')
                                        <form action="{{ route('direktur.anggaran_lppm.ratify', $a->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm"
                                                onclick="return confirm('Sahkan anggaran LPPM tahun {{ $a->tahun }}? Tindakan ini tidak dapat dibatalkan.')">
                                                <i class="fas fa-stamp mr-1"></i> Sahkan
                                            </button>
                                        </form>
                                    @elseif($a->status === 'disahkan')
                                        <span class="badge badge-success px-2 py-1">
                                            <i class="fas fa-check-double mr-1"></i> Disahkan
                                        </span><br>
                                        <small class="text-muted">{{ $a->ratified_at?->format('d M Y') }}</small>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center p-4 text-muted">
                                    Belum ada data anggaran LPPM.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MODAL RINCIAN PER ANGGARAN --}}
@foreach($anggaran as $a)
<div class="modal fade" id="modalRincian{{ $a->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-chart-pie mr-2"></i>
                    Rincian Anggaran LPPM — Tahun {{ $a->tahun }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="alert alert-info py-2 mb-0">
                            <small>Total Anggaran (Wadir II)</small><br>
                            <strong>Rp {{ number_format($a->total_anggaran, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert {{ $a->total_alokasi > $a->total_anggaran ? 'alert-danger' : 'alert-success' }} py-2 mb-0">
                            <small>Total Dialokasikan LPPM</small><br>
                            <strong>Rp {{ number_format($a->total_alokasi, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-warning py-2 mb-0">
                            <small>Sisa Tidak Dialokasikan</small><br>
                            <strong>Rp {{ number_format($a->sisa_anggaran, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>

                @if($a->rincian->isEmpty())
                    <p class="text-muted text-center">Belum ada rincian dari LPPM.</p>
                @else
                    @foreach($a->rincian as $r)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="font-weight-bold">{{ $r->nama_rincian }}</span>
                            <span class="small text-muted">
                                Alokasi: <strong>Rp {{ number_format($r->jumlah_alokasi, 0, ',', '.') }}</strong>
                                | Terpakai: <strong class="text-success">Rp {{ number_format($r->jumlah_terpakai, 0, ',', '.') }}</strong>
                            </span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar {{ $r->persen_terpakai > 90 ? 'bg-danger' : ($r->persen_terpakai > 60 ? 'bg-warning' : 'bg-success') }}"
                                style="width: {{ min($r->persen_terpakai, 100) }}%">
                                {{ $r->persen_terpakai }}%
                            </div>
                        </div>
                        @if($r->keterangan)
                            <small class="text-muted">{{ $r->keterangan }}</small>
                        @endif
                    </div>
                    @endforeach
                @endif
            </div>
            <div class="modal-footer bg-whitesmoke">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                @if($a->status === 'diverifikasi')
                    <form action="{{ route('direktur.anggaran_lppm.ratify', $a->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success"
                            onclick="return confirm('Sahkan anggaran LPPM tahun {{ $a->tahun }}?')">
                            <i class="fas fa-stamp mr-1"></i> Sahkan Anggaran Ini
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#table-anggaran-direktur').DataTable({
            order: [[1, 'desc']],
            language: { emptyTable: 'Belum ada data anggaran.' }
        });
    });
</script>
@endpush
