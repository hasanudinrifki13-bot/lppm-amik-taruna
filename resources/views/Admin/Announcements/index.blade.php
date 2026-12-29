@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kelola Berita & Pengumuman</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="{{ route('announcements.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Baru</a></div>
        </div>
    </div>

    <div class="section-body">
        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group" role="group">
                    <a href="{{ route('announcements.index') }}" class="btn {{ !request('tipe') ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                    <a href="{{ route('announcements.index', ['tipe' => 'berita']) }}" class="btn {{ request('tipe') == 'berita' ? 'btn-primary' : 'btn-outline-primary' }}">Berita Khusus</a>
                    <a href="{{ route('announcements.index', ['tipe' => 'pengumuman']) }}" class="btn {{ request('tipe') == 'pengumuman' ? 'btn-primary' : 'btn-outline-primary' }}">Pengumuman</a>
                </div>
            </div>
        </div>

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
                <h4>Daftar Berita dan Pengumuman</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-md" id="table-announcements">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Penulis</th>
                                <th class="text-center">Aktif</th>
                                <th class="text-center">Gambar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($announcements as $announcement)
                                <tr>
                                    <td class="align-middle">{{ $announcement->judul }}</td>
                                    <td class="align-middle">
                                        @if($announcement->tipe == 'pengumuman')
                                            <span class="badge badge-warning">Pengumuman</span>
                                        @else
                                            <span class="badge badge-primary">Berita</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">{{ $announcement->penulis }}</td>
                                    <td class="align-middle text-center">
                                        @if($announcement->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($announcement->gambar)
                                            <img src="{{ asset('uploads/' . $announcement->gambar) }}" alt="Gambar" class="img-thumbnail" style="height:60px; width:auto;">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-sm btn-warning mb-1"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('announcements.toggle', $announcement->id) }}" method="POST" class="d-inline mb-1">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-{{ $announcement->is_active ? 'danger' : 'success' }}" title="Toggle Active">
                                                <i class="fas fa-toggle-{{ $announcement->is_active ? 'on' : 'off' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" class="d-inline mb-1" onsubmit="return confirm('Hapus berita ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                        </form>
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
@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($("#table-announcements").length > 0) {
            $("#table-announcements").DataTable({
                "language": {
                    "emptyTable": "Tidak ada berita atau pengumuman."
                },
                "columnDefs": [
                    { "sortable": false, "targets": [4, 5] }
                ]
            });
        }
    });
</script>
@endpush
