@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Catatan Pelaksanaan & Dokumentasi</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Pelaksanaan</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Daftar Kegiatan Berjalan</h2>
        <p class="section-lead">Pilih proposal di bawah ini untuk mengisi catatan harian, uraian kegiatan, dan unggah foto dokumentasi.</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="card card-primary">
            <div class="card-header">
                <h4>Proposal dengan Surat Tugas Aktif</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-1">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Judul Proposal / Skema</th>
                                <th>Nomor Surat Tugas</th>
                                <th class="text-center">Jumlah Catatan</th>
                                <th>Status Pelaksanaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposals as $index => $p)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $p->judul }}</strong><br>
                                    <span class="badge badge-info mt-1">{{ ucfirst($p->jenis) }}</span>
                                    <small class="text-muted ml-2">Tahun: {{ $p->tahun }}</small>
                                </td>
                                <td>
                                    @if($p->nomor_surat_tugas)
                                        <code class="text-primary font-weight-bold">{{ $p->nomor_surat_tugas }}</code>
                                    @else
                                        <span class="badge badge-secondary" title="Menunggu Admin Menerbitkan Surat Tugas"><i class="fas fa-clock"></i> Menunggu Admin</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Menghitung jumlah logbook yang sudah diinput --}}
                                    <div class="badge badge-light">{{ $p->pelaksanaans_count ?? $p->pelaksanaans->count() }} Kegiatan</div>
                                </td>
                                <td>
                                    @if($p->status_laporan == 'disetujui')
                                        <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Selesai</span>
                                    @else
                                        <span class="badge badge-warning"><i class="fas fa-spinner fa-spin mr-1"></i> Sedang Berjalan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->nomor_surat_tugas)
                                        <a href="{{ route('dosen.pelaksanaan.detail', $p->id) }}" class="btn btn-primary btn-sm btn-icon icon-left">
                                            <i class="fas fa-list"></i> Logbook & Foto
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm btn-icon icon-left" disabled title="Terkunci: Tunggu Admin menerbitkan Surat Tugas">
                                            <i class="fas fa-lock"></i> Terkunci
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center p-4">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fas fa-folder-open"></i>
                                        </div>
                                        <h2>Belum Ada Proposal Siap Jalan</h2>
                                        <p class="lead">Hanya proposal yang sudah diterbitkan <strong>Surat Tugas</strong>-nya oleh Administrasi yang akan muncul di sini.</p>
                                    </div>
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
@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    // Inisialisasi DataTables jika Anda menggunakannya
    $(document).ready(function() {
        if ($("#table-1").length > 0) {
            $("#table-1").dataTable({
                "columnDefs": [
                    { "sortable": false, "targets": [5] }
                ]
            });
        }
    });
</script>
@endpush
