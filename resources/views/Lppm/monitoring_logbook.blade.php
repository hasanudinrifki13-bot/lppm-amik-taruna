@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <div class="section-header-back">
            <a href="{{ route('lppm.monitoring.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
        <h1>Monitoring Logbook</h1>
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

        <div class="card card-primary">
            <div class="card-header">
                <h4>{{ $proposal->judul }} <small class="text-muted">({{ $proposal->user->name }})</small></h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-logbook">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 5%">No</th>
                                <th style="width: 15%">Tanggal</th>
                                <th style="width: 25%">Uraian Kegiatan</th>
                                <th style="width: 15%">Gambar/Bukti</th>
                                <th style="width: 25%">Komentar LPPM</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposal->pelaksanaans->sortBy('tanggal') as $index => $log)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($log->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    {{ $log->uraian }} <br>
                                    <span class="badge badge-light text-small mt-1">Progres: {{ $log->capaian }}%</span>
                                </td>
                                <td class="text-center">
                                    @if($log->foto)
                                        <a href="{{ route('berkas.lihat', $log->foto) }}" target="_blank" title="Klik untuk perbesar">
                                            <img src="{{ route('berkas.lihat', $log->foto) }}"
                                                 width="80"
                                                 class="img-thumbnail shadow-sm hover-zoom"
                                                 onerror="this.parentElement.innerHTML='<span class=\'text-muted small\'><i class=\'fas fa-image\'></i> Tidak ditemukan</span>';">
                                        </a>
                                    @else
                                        <span class="text-muted small"><i class="fas fa-image"></i> Tidak ada foto</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->komentar_thread && is_array($log->komentar_thread) && count($log->komentar_thread) > 0)
                                        <div style="max-height: 120px; overflow-y: auto; font-size: 0.85em;">
                                            @foreach($log->komentar_thread as $komentar)
                                                <div class="mb-2 pb-1 border-bottom">
                                                    <strong class="text-primary">{{ $komentar['pengirim'] }}</strong>
                                                    <span class="text-muted small">({{ \Carbon\Carbon::parse($komentar['waktu'])->format('d/m/y H:i') }})</span><br>
                                                    <span>{{ $komentar['pesan'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif($log->komentar_lppm)
                                        <div class="text-primary font-italic small">
                                            <i class="fas fa-comment-dots"></i> {{ $log->komentar_lppm }}
                                        </div>
                                    @else
                                        <span class="text-muted small italic">Belum ada komentar</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning shadow-sm" data-toggle="modal" data-target="#modalEdit{{ $log->id }}" title="Kelola Komentar">
                                        <i class="fas fa-pencil-alt"></i> Komentar
                                    </button>

                                    <form action="{{ route('lppm.logbook.destroy', $log->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-message="Hapus data logbook dan dokumentasi ini?">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada catatan kegiatan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MODAL EDIT KOMENTAR --}}
@foreach($proposal->pelaksanaans as $log)
<div class="modal fade" id="modalEdit{{ $log->id }}" tabindex="-1" role="dialog" data-backdrop="false" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Kelola Komentar LPPM</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('lppm.logbook.update_manual', $log->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        {{-- Kolom Kiri: Preview Gambar (Sesuai kolom 'foto') --}}
                        <div class="col-md-5 text-center border-right">
                            <label class="font-weight-bold d-block">Bukti Kegiatan:</label>
                            @if($log->foto)
                                <img src="{{ route('berkas.lihat', $log->foto) }}"
                                     class="img-fluid rounded shadow-sm mb-3"
                                     style="max-height: 250px; width: 100%; object-fit: cover;"
                                     onerror="this.onerror=null; this.src='https://placehold.co/300x200?text=Gambar+Tidak+Ditemukan';">
                            @else
                                <div class="p-4 bg-light rounded mb-3 text-muted border">Tidak ada lampiran foto</div>
                            @endif
                            <div class="text-left mt-2">
                                <label class="font-weight-bold text-small">Uraian Dosen:</label>
                                <p class="p-2 bg-light rounded shadow-sm" style="font-size: 0.85em; max-height: 100px; overflow-y: auto;">{{ $log->uraian }}</p>
                                <input type="hidden" name="uraian" value="{{ $log->uraian }}">
                            </div>
                        </div>

                        {{-- Kolom Kanan: Input Komentar --}}
                        <div class="col-md-7">
                            {{-- Riwayat Komentar --}}
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Riwayat Komentar:</label>
                                <div class="p-3 bg-light rounded border" style="height: 150px; overflow-y: auto;">
                                    @if($log->komentar_thread && is_array($log->komentar_thread) && count($log->komentar_thread) > 0)
                                        @foreach($log->komentar_thread as $komentar)
                                            <div class="mb-2">
                                                <strong class="text-primary">{{ $komentar['pengirim'] }}</strong>
                                                <span class="text-muted small">({{ \Carbon\Carbon::parse($komentar['waktu'])->format('d M Y H:i') }})</span><br>
                                                <span>{{ $komentar['pesan'] }}</span>
                                            </div>
                                        @endforeach
                                    @elseif($log->komentar_lppm)
                                        <div class="mb-2">
                                            <strong class="text-primary">LPPM (Migrasi Data)</strong><br>
                                            <span>{{ $log->komentar_lppm }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted italic small">Belum ada percakapan.</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Form Tambah Komentar --}}
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark">Komentar / Arahan Baru LPPM:</label>
                                <textarea name="komentar_lppm" class="form-control" rows="4" placeholder="Ketik balasan Anda di sini... Akan ditambahkan ke thread di atas." style="height: 100px !important; border: 1px solid #ffc107; resize: none;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 shadow-sm">Simpan Komentar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<style>
    .hover-zoom { transition: transform .2s; }
    .hover-zoom:hover { transform: scale(1.1); z-index: 5; position: relative; }
    .text-small { font-size: 0.85rem; }
    .italic { font-style: italic; }
</style>
@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($("#table-logbook").length) {
            $("#table-logbook").DataTable({
                "language": {
                    "emptyTable": "Belum ada catatan kegiatan."
                }
            });
        }
    });
</script>
@endpush
