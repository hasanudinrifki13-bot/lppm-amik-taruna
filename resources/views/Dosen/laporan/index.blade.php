@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Laporan Akhir Penelitian & Penmas</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Laporan Akhir</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Pelaporan Hasil Kegiatan</h2>
        <p class="section-lead">Unggah dokumen laporan akhir dalam format PDF untuk ditinjau oleh LPPM.</p>

        {{-- Kartu Download Pedoman --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-info shadow-sm mb-0">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <h6 class="text-info mb-1"><i class="fas fa-info-circle mr-1"></i> Pedoman Penyusunan Laporan Akhir</h6>
                                <p class="text-muted mb-0 small">Pastikan format laporan Anda sesuai dengan buku pedoman terbaru sebelum diunggah.</p>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ asset('assets/pedoman/pedoman_penelitian.pdf') }}" target="_blank" class="btn btn-primary btn-sm mr-2 shadow-sm">
                                    <i class="fas fa-download mr-1"></i> Pedoman Penelitian
                                </a>
                                <a href="{{ asset('assets/pedoman/pedoman_pengabdian.pdf') }}" target="_blank" class="btn btn-success btn-sm shadow-sm">
                                    <i class="fas fa-download mr-1"></i> Pedoman Pengabdian
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            </div>
        @endif

        <div class="card card-primary">
            <div class="card-header">
                <h4>Daftar Laporan Final</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-laporan">
                        <thead>
                            <tr>
                                <th>Judul Kegiatan</th>
                                <th>Jenis</th>
                                <th class="text-center">Progres Logbook</th>
                                <th class="text-center">Status Laporan</th>
                                <th class="text-center">Dokumen PDF</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposals as $p)
                            @php
                                $totalCapaian = $p->pelaksanaans->sum('capaian');
                                $progresOk = $totalCapaian >= 100;
                            @endphp
                            <tr>
                                <td><strong>{{ $p->judul }}</strong></td>
                                <td>{{ ucfirst($p->jenis) }}</td>
                                <td class="text-center">
                                    @php
                                        $barColor = $totalCapaian >= 100 ? 'bg-success' : ($totalCapaian >= 50 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <div class="progress" style="height: 18px; min-width: 120px;">
                                        <div class="progress-bar {{ $barColor }} progress-bar-striped"
                                             role="progressbar"
                                             style="width: {{ min($totalCapaian, 100) }}%"
                                             aria-valuenow="{{ $totalCapaian }}"
                                             aria-valuemin="0" aria-valuemax="100">
                                            {{ $totalCapaian }}%
                                        </div>
                                    </div>
                                    @if(!$progresOk)
                                        <small class="text-danger"><i class="fas fa-lock mr-1"></i>Harus 100% untuk unggah laporan</small>
                                    @else
                                        <small class="text-success"><i class="fas fa-check-circle mr-1"></i>Siap unggah laporan</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($p->status_laporan == 'belum_unggah')
                                        <span class="badge badge-warning">Belum Unggah</span>
                                    @elseif($p->status_laporan == 'diproses')
                                        <span class="badge badge-info">Menunggu Review</span>
                                    @elseif($p->status_laporan == 'disetujui')
                                        <span class="badge badge-success">Terverifikasi</span>
                                    @elseif($p->status_laporan == 'revisi')
                                        <span class="badge badge-danger">Perlu Revisi</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($p->file_laporan_akhir)
                                        <a href="{{ route('berkas.lihat', $p->file_laporan_akhir) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-file-pdf"></i> Lihat Laporan
                                        </a>
                                    @else
                                        <span class="text-muted small"><em>Belum ada file</em></span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center" style="gap: 8px;">
                                        @if($p->status_laporan != 'disetujui')
                                            @if($progresOk)
                                                <button class="btn btn-primary btn-sm btn-icon icon-left"
                                                        onclick="openUploadModal('{{ $p->id }}', '{{ $p->judul }}')">
                                                    <i class="fas fa-plus"></i> {{ $p->file_laporan_akhir ? 'Update Laporan' : 'Tambah Laporan' }}
                                                </button>
                                            @else
                                                <button class="btn btn-secondary btn-sm btn-icon icon-left" disabled
                                                        title="Progres logbook belum 100%. Saat ini: {{ $totalCapaian }}%">
                                                    <i class="fas fa-lock"></i> Progres {{ $totalCapaian }}%
                                                </button>
                                            @endif
                                        @else
                                            <button class="btn btn-success btn-sm disabled"><i class="fas fa-check"></i> Selesai</button>
                                        @endif
                                        <a href="{{ route('kakak-tangguh.form', $p->id) }}" class="btn btn-outline-success btn-sm icon-left"><i class="fas fa-file-excel"></i> Data Kakak Tangguh</a>
                                        <a href="{{ route('dosen.pelaksanaan.pdf', $p->id) }}" target="_blank" class="btn btn-warning btn-sm icon-left">
                                            <i class="fas fa-file-pdf"></i> Cetak Logbook
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center p-4">Tidak ada data proposal yang siap dilaporkan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalUploadLaporan" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="formUploadLaporan" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload Laporan Akhir</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Kegiatan</label>
                        <input type="text" id="modal_judul" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label>File Laporan (PDF)</label>
                        <div class="custom-file">
                            <input type="file" name="file_laporan" class="custom-file-input" id="customFile" accept=".pdf" required>
                            <label class="custom-file-label" for="customFile">Pilih file...</label>
                        </div>
                        <small class="text-muted">Ukuran maksimal 10MB (Format: PDF)</small>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Unggah Sekarang</button>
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
        if ($("#table-laporan").length > 0) {
            $("#table-laporan").dataTable({
                "columnDefs": [
                    { "sortable": false, "targets": [2, 3, 4, 5] }
                ]
            });
        }
    });

    function openUploadModal(id, judul) {
        // Set action form secara dinamis
        let url = "{{ route('dosen.laporan.store', ':id') }}";
        url = url.replace(':id', id);
        $('#formUploadLaporan').attr('action', url);

        // Set judul di modal
        $('#modal_judul').val(judul);

        // Tampilkan modal
        $('#modalUploadLaporan').modal('show');
    }

    // Script agar nama file muncul saat dipilih
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush
