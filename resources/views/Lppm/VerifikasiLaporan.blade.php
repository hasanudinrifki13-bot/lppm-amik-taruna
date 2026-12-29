@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Verifikasi Laporan Akhir</h1>
    </div>

    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="card card-primary">
            <div class="card-header">
                <h4>Daftar Laporan Masuk</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Tinjau laporan akhir dan tentukan apakah laporan diterima atau memerlukan revisi.</p>
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-laporan-lppm">
                        <thead>
                            <tr>
                                <th>Dosen Pengusul</th>
                                <th>Judul Kegiatan</th>
                                <th class="text-center">Dokumen</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporan as $l)
                            <tr>
                                <td>
                                    <strong>{{ $l->user->name }}</strong><br>
                                    <small>{{ $l->user->nidn }}</small>
                                </td>
                                <td>{{ $l->judul }}</td>
                                <td class="text-center">
                                    <a href="{{ route('berkas.lihat', $l->file_laporan_akhir) }}" target="_blank" class="btn btn-danger btn-sm">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                </td>
                                <td class="text-center">
                                    @if($l->status_laporan == 'diproses')
                                        <span class="badge badge-info">Menunggu Review</span>
                                    @elseif($l->status_laporan == 'disetujui')
                                        <span class="badge badge-success">Terverifikasi</span>
                                    @else
                                        <span class="badge badge-warning">Revisi</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalReview{{ $l->id }}">
                                        Tinjau Laporan
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Modal Review --}}
@foreach($laporan as $l)
<div class="modal fade" id="modalReview{{ $l->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('lppm.laporan.approve', $l->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Review Laporan: {{ $l->user->name }}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Keputusan Verifikasi</label>
                        <select name="status_laporan" class="form-control" required>
                            <option value="disetujui" {{ $l->status_laporan == 'disetujui' ? 'selected' : '' }}>Setujui Laporan</option>
                            <option value="revisi" {{ $l->status_laporan == 'revisi' ? 'selected' : '' }}>Kembalikan untuk Revisi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan / Alasan (Opsional)</label>
                        <textarea name="catatan_laporan" class="form-control" rows="4" placeholder="Berikan catatan jika ada revisi...">{{ $l->catatan_laporan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                </div>
            </form>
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
        if ($("#table-laporan-lppm").length > 0) {
            $("#table-laporan-lppm").DataTable({
                "language": {
                    "emptyTable": "Belum ada laporan akhir yang diunggah."
                },
                "columnDefs": [
                    { "sortable": false, "targets": [2, 4] }
                ]
            });
        }
    });
</script>
@endpush
