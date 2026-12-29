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
                    <form method="GET" action="{{ route('wadir_ii.anggaran_rincian.index') }}" class="d-flex align-items-center" style="gap: 15px;">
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

        {{-- TABEL RINCIAN --}}
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-th-list mr-2"></i>Rincian Alokasi Anggaran {{ $anggaran->tahun }}</h4>
                @if($anggaran->status !== 'disahkan')
                <div class="card-header-action">
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalTambahRincian">
                        <i class="fas fa-plus mr-1"></i> Tambah Rincian
                    </button>
                </div>
                @endif
            </div>
            <div class="card-body">
                @if($anggaran->rincian->isEmpty())
                    <div class="text-center p-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Belum ada rincian. Klik "Tambah Rincian" untuk menambah kategori (misal: Penelitian, Pengabdian, SINTA, Cek Plagiasi, dll).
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
                                @if($anggaran->status !== 'disahkan' && $anggaran->is_active)
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-warning btn-sm" data-toggle="modal"
                                        data-target="#modalEditRincian{{ $r->id }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('wadir_ii.anggaran_rincian.destroy', $r->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm btn-hapus-rincian"
                                            data-id="{{ $r->id }}" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                @elseif(!$anggaran->is_active)
                                    <span class="badge badge-secondary"><i class="fas fa-lock mr-1"></i>Ditutup</span>
                                @endif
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

{{-- MODAL TAMBAH RINCIAN --}}
@if($anggaran && $anggaran->status !== 'disahkan')
<div class="modal fade" id="modalTambahRincian" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('wadir_ii.anggaran_rincian.store') }}" method="POST">
                @csrf
                <input type="hidden" name="anggaran_lppm_id" value="{{ $anggaran->id }}">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Tambah Rincian Anggaran {{ $anggaran->tahun }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Rincian <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rincian" class="form-control" required
                            placeholder="Contoh: Penelitian, Pengabdian, SINTA, Cek Plagiasi, dll">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Jumlah Alokasi (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_alokasi" class="form-control" required min="0"
                            placeholder="Contoh: 50000000">
                        <small class="text-muted">
                            Sisa anggaran yang belum dialokasikan:
                            <strong>Rp {{ number_format($anggaran->sisa_anggaran, 0, ',', '.') }}</strong>
                        </small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                            placeholder="Catatan tambahan untuk rincian ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan Rincian</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT RINCIAN --}}
@foreach($anggaran->rincian as $r)
<div class="modal fade" id="modalEditRincian{{ $r->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('wadir_ii.anggaran_rincian.update', $r->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Rincian: {{ $r->nama_rincian }}</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Rincian <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rincian" class="form-control" value="{{ $r->nama_rincian }}" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Jumlah Alokasi (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_alokasi" class="form-control" value="{{ $r->jumlah_alokasi }}" required min="0">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Realisasi / Sudah Terpakai (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_terpakai" class="form-control" value="{{ $r->jumlah_terpakai }}" required min="0">
                        <small class="text-muted">Update angka ini setiap ada pengeluaran aktual.</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ $r->keterangan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endif

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // SweetAlert hapus rincian
    $(document).on('click', '.btn-hapus-rincian', function(e) {
        e.preventDefault();
        let form = $(this).closest('form');
        Swal.fire({
            title: 'Hapus Rincian?',
            text: 'Data rincian ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush

