@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Riwayat Pengesahan Pendanaan</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item"><a href="{{ route('direktur.pengesahan') }}">Pengesahan</a></div>
            <div class="breadcrumb-item">Riwayat</div>
        </div>
    </div>

    <div class="section-body">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            </div>
        @endif

        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-history mr-2"></i>Arsip Pengesahan Selesai</h4>
                <div class="card-header-action">
                    <span class="badge badge-success px-3 py-2" style="font-size:14px;">Total Selesai: {{ $riwayat->count() }}</span>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    Daftar semua proposal yang telah berhasil disahkan pendanaannya oleh Direktur.
                    Catatan pengesahan dapat diedit jika diperlukan penyesuaian.
                </p>
                @if($riwayat->isEmpty())
                    <div class="empty-state p-4 text-center">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada riwayat pengesahan.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-md" id="table-riwayat">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Dosen Pengusul</th>
                                    <th>Judul Proposal</th>
                                    <th class="text-center">Dana PT Diajukan</th>
                                    <th class="text-center">Dana Disetujui Wadir II</th>
                                    <th class="text-center">Status</th>
                                    <th>Catatan Wadir II</th>
                                    <th>Catatan Pengesahan Direktur</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat as $idx => $r)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <strong>{{ $r->user->name }}</strong><br>
                                        <small class="text-muted">{{ $r->user->prodi ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <span class="font-weight-600">{{ $r->judul }}</span><br>
                                        <span class="badge badge-light border border-info text-info">{{ ucfirst($r->jenis) }}</span>
                                        @if($r->tahun)
                                            <span class="badge badge-secondary ml-1">{{ $r->tahun }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-warning font-weight-bold" style="font-size:12px;">
                                            Rp {{ number_format($r->dana_pt, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success font-weight-bold" style="font-size:12px;">
                                            Rp {{ number_format($r->dana_disetujui, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success px-2 py-1">
                                            <i class="fas fa-check-circle mr-1"></i>Disahkan
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $r->catatan_keuangan ?? '-' }}</small>
                                    </td>
                                    <td style="max-width: 220px;">
                                        <small>{{ $r->catatan_direktur ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-warning btn-sm shadow-sm"
                                            data-toggle="modal"
                                            data-target="#modalEditPengesahan"
                                            data-id="{{ $r->id }}"
                                            data-judul="{{ $r->judul }}"
                                            data-dosen="{{ $r->user->name }}"
                                            data-dana_pt="{{ number_format($r->dana_pt, 0, ',', '.') }}"
                                            data-dana_disetujui="{{ number_format($r->dana_disetujui, 0, ',', '.') }}"
                                            data-catatan="{{ $r->catatan_direktur }}">
                                            <i class="fas fa-edit mr-1"></i> Edit Catatan
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="text-right">
            <a href="{{ route('direktur.pengesahan') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Antrian
            </a>
        </div>
    </div>
</section>

{{-- Modal Edit Pengesahan (1 modal, diisi via JS) --}}
<div class="modal fade" id="modalEditPengesahan" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-lg border-0">
            <form id="formEditPengesahan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Catatan Pengesahan</h5>
                    <button type="button" class="close text-dark" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">

                    {{-- Ringkasan proposal (read-only) --}}
                    <div class="alert alert-light border" style="border-left: 4px solid #ffc107 !important;">
                        <div class="row">
                            <div class="col-md-8">
                                <label class="font-weight-bold text-muted small mb-0">JUDUL PROPOSAL</label>
                                <p class="font-weight-bold text-dark mb-1" id="edit_judul">—</p>
                                <label class="font-weight-bold text-muted small mb-0">DOSEN PENGUSUL</label>
                                <p class="mb-0" id="edit_dosen">—</p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="mb-2">
                                    <div class="text-muted small font-weight-bold">DANA PT DIAJUKAN</div>
                                    <div class="h6 text-warning font-weight-bold mt-1" id="edit_dana_pt">—</div>
                                </div>
                                <div>
                                    <div class="text-muted small font-weight-bold">DANA DISETUJUI WADIR II</div>
                                    <div class="h6 text-success font-weight-bold mt-1" id="edit_dana_disetujui">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info py-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        <small>Anda dapat mengubah <strong>Keputusan Pengesahan</strong> atau sekadar memperbarui catatannya.</small>
                    </div>

                    <div class="form-group mt-3">
                        <label class="font-weight-bold">Keputusan Pengesahan <span class="text-danger">*</span></label>
                        <select name="status_keuangan" class="form-control font-weight-bold" required>
                            <option value="disahkan">Tetap Disahkan (Selesai)</option>
                            <option value="batal">Batal Pengesahan (Kembalikan ke Antrean Direktur)</option>
                            <option value="tolak">Tolak Pendanaan (Kembalikan ke Pengusul)</option>
                        </select>
                    </div>

                    <div class="form-group mt-2">
                        <label class="font-weight-bold">Catatan / Pernyataan Pengesahan <span class="text-danger">*</span></label>
                        <textarea name="catatan_direktur" id="edit_catatan_direktur"
                            class="form-control" rows="4" required
                            placeholder="Perbarui catatan pengesahan..."></textarea>
                        <small class="text-muted">Catatan ini merupakan rekam jejak pengesahan resmi Direktur.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $("#table-riwayat").DataTable({
            "order": [[0, "desc"]],
            "language": { "emptyTable": "Belum ada riwayat pengesahan." }
        });

        // Isi modal edit saat tombol diklik
        $('#modalEditPengesahan').on('show.bs.modal', function(event) {
            const btn = $(event.relatedTarget);
            const id   = btn.data('id');
            const url  = "{{ route('direktur.edit_pengesahan', ':id') }}".replace(':id', id);

            $('#formEditPengesahan').attr('action', url);
            $('#edit_judul').text(btn.data('judul'));
            $('#edit_dosen').text(btn.data('dosen'));
            $('#edit_dana_pt').text('Rp ' + btn.data('dana_pt'));
            $('#edit_dana_disetujui').text('Rp ' + btn.data('dana_disetujui'));
            $('#edit_catatan_direktur').val(''); // Kosongkan agar hanya menambah komen baru
        });
    });
</script>
@endpush
