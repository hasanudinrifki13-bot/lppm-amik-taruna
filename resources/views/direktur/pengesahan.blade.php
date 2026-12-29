@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Pengesahan Pendanaan Anggaran</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Pengesahan Pendanaan</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Antrian Pengesahan</h2>
        <p class="section-lead">Proposal Dana PT yang telah diverifikasi ketersediaan anggarannya oleh Wadir II dan menunggu pengesahan resmi dari Direktur.</p>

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
                    <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            </div>
        @endif

        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-stamp mr-2"></i>Menunggu Pengesahan Direktur</h4>
                <div class="card-header-action">
                    <span class="badge badge-danger px-3 py-2" style="font-size:14px;">{{ $antrean->count() }} Proposal</span>
                </div>
            </div>
            <div class="card-body">
                @if($antrean->isEmpty())
                    <div class="empty-state p-5 text-center">
                        <div class="empty-state-icon bg-success text-white" style="width:80px;height:80px;line-height:80px;border-radius:50%;margin:0 auto 20px;font-size:40px;display:inline-flex;align-items:center;justify-content:center;">
                            <i class="fas fa-check"></i>
                        </div>
                        <h2 class="font-weight-bold h4 text-dark mb-2">Semua Selesai</h2>
                        <p class="lead text-muted">Tidak ada proposal yang menunggu pengesahan saat ini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-md" id="table-pengesahan">
                            <thead>
                                <tr class="text-center">
                                    <th>#</th>
                                    <th class="text-left">Dosen Pengusul</th>
                                    <th class="text-left">Judul & Jenis</th>
                                    <th>Dana PT Diajukan</th>
                                    <th>Dana Disetujui Wadir II</th>
                                    <th>Jenis Persetujuan</th>
                                    <th>Catatan Wadir II</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($antrean as $idx => $p)
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td>
                                        <strong>{{ $p->user->name }}</strong><br>
                                        <small class="text-muted">{{ $p->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $p->user->nidn }}</small><br>
                                        <small class="text-muted">{{ $p->user->prodi ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <span class="font-weight-600">{{ $p->judul }}</span><br>
                                        <span class="badge badge-light border border-primary text-primary">{{ ucfirst($p->jenis) }}</span>
                                        @if($p->tahun)
                                            <span class="badge badge-secondary ml-1">{{ $p->tahun }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="badge badge-warning shadow-sm font-weight-bold px-2 py-1" style="font-size:13px;">
                                            Rp {{ number_format($p->dana_pt, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        {{-- DANA DISETUJUI WADIR II – ditampilkan jelas --}}
                                        @if($p->dana_disetujui > 0)
                                            <div class="badge badge-success shadow-sm font-weight-bold px-2 py-1" style="font-size:13px;">
                                                Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}
                                            </div>
                                            @if($p->dana_disetujui < $p->dana_pt)
                                                <div class="mt-1">
                                                    <small class="text-danger">
                                                        <i class="fas fa-arrow-down mr-1"></i>
                                                        Selisih: Rp {{ number_format($p->dana_pt - $p->dana_disetujui, 0, ',', '.') }}
                                                    </small>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($p->status_keuangan == 'menunggu_direktur')
                                            <span class="badge badge-success px-2 py-1">
                                                <i class="fas fa-check mr-1"></i>Dana Ada (Penuh)
                                            </span>
                                        @elseif($p->status_keuangan == 'relokasi_disetujui_lppm')
                                            <span class="badge badge-primary px-2 py-1">
                                                <i class="fas fa-sync mr-1"></i>Relokasi Anggaran<br>
                                                <small>(Disetujui LPPM)</small>
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($p->catatan_keuangan)
                                            <small class="text-dark">{{ $p->catatan_keuangan }}</small>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                        @if($p->catatan)
                                            <div class="mt-1"><small class="text-info"><strong>LPPM:</strong> {{ $p->catatan }}</small></div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-primary btn-sm shadow-sm"
                                            data-toggle="modal" data-target="#modalSahkan{{ $p->id }}">
                                            <i class="fas fa-stamp mr-1"></i> Sahkan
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

        {{-- Link ke riwayat --}}
        <div class="text-right">
            <a href="{{ route('direktur.riwayat_pengesahan') }}" class="btn btn-outline-secondary">
                <i class="fas fa-history mr-1"></i> Lihat Riwayat Pengesahan
            </a>
        </div>
    </div>
</section>

{{-- Modal Sahkan per proposal --}}
@foreach($antrean as $p)
<div class="modal fade" id="modalSahkan{{ $p->id }}" tabindex="-1" role="dialog" data-backdrop="false" style="background:rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-lg border-0">
            <form action="{{ route('direktur.sahkan', $p->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-stamp mr-2"></i>Pengesahan Pendanaan Anggaran</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    {{-- Ringkasan Proposal --}}
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <div class="form-group mb-1">
                                <label class="font-weight-bold text-muted small mb-0">JUDUL PROPOSAL</label>
                                <p class="font-weight-bold text-dark mb-0">{{ $p->judul }}</p>
                            </div>
                            <div class="form-group mb-1">
                                <label class="font-weight-bold text-muted small mb-0">DOSEN PENGUSUL</label>
                                <p class="mb-0">{{ $p->user->name }} <small class="text-muted">({{ $p->user->prodi ?? '-' }})</small></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-1">
                                <label class="font-weight-bold text-muted small mb-0">JENIS KEGIATAN</label>
                                <p class="mb-0"><span class="badge badge-info">{{ ucfirst($p->jenis) }}</span></p>
                            </div>
                            <div class="form-group mb-1">
                                <label class="font-weight-bold text-muted small mb-0">TAHUN</label>
                                <p class="mb-0">{{ $p->tahun ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Info Anggaran dari Wadir II --}}
                    <div class="alert alert-light border" style="border-left: 4px solid #007bff !important;">
                        <strong><i class="fas fa-university mr-1 text-primary"></i>Verifikasi Anggaran oleh Wadir II</strong>
                        <div class="row mt-2">
                            <div class="col-md-4 text-center">
                                <div class="text-muted small font-weight-bold">DANA PT DIAJUKAN</div>
                                <div class="h5 font-weight-bold text-warning mt-1">Rp {{ number_format($p->dana_pt, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="text-muted small font-weight-bold">DANA DISETUJUI WADIR II</div>
                                <div class="h5 font-weight-bold text-success mt-1">Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="text-muted small font-weight-bold">JENIS KEPUTUSAN WADIR II</div>
                                <div class="mt-1">
                                    @if($p->status_keuangan == 'menunggu_direktur')
                                        <span class="badge badge-success px-2 py-1">Dana Ada (Penuh)</span>
                                    @else
                                        <span class="badge badge-primary px-2 py-1">Relokasi Anggaran</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        </div>
                        @if($p->komentar_thread && is_array($p->komentar_thread) && count($p->komentar_thread) > 0)
                            <div class="mt-2 p-2 bg-white rounded border">
                                <label class="font-weight-bold text-muted small mb-1">RIWAYAT KOMENTAR:</label>
                                <div style="max-height: 150px; overflow-y: auto;">
                                    @foreach($p->komentar_thread as $komentar)
                                        <div class="mb-1">
                                            <strong class="text-{{ $komentar['pengirim'] == 'LPPM' ? 'primary' : ($komentar['pengirim'] == 'Wadir II' ? 'warning' : 'success') }}">{{ $komentar['pengirim'] }}</strong>
                                            <small class="text-muted">({{ \Carbon\Carbon::parse($komentar['waktu'])->format('d M Y H:i') }})</small>: 
                                            <span style="font-size: 0.9em;">{{ $komentar['pesan'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            @if($p->catatan_keuangan)
                                <div class="mt-2 p-2 bg-white rounded border">
                                    <small><strong>Catatan Wadir II (Migrasi Data):</strong> {{ $p->catatan_keuangan }}</small>
                                </div>
                            @endif
                            @if($p->catatan && $p->status_keuangan == 'relokasi_disetujui_lppm')
                                <div class="mt-1 p-2 bg-white rounded border">
                                    <small><strong>Catatan LPPM (Migrasi Data):</strong> {{ $p->catatan }}</small>
                                </div>
                            @endif
                        @endif
                    </div>

                    {{-- Form Catatan Direktur --}}
                    <div class="form-group mt-3">
                        <label class="font-weight-bold">Catatan / Pernyataan Pengesahan <span class="text-danger">*</span></label>
                        <textarea name="catatan_direktur" class="form-control" rows="3" required
                            placeholder="Contoh: Dana anggaran sebesar Rp ... disahkan untuk kegiatan {{ ucfirst($p->jenis) }} tahun {{ $p->tahun }}..."></textarea>
                        <small class="text-muted">Catatan ini akan tersimpan sebagai rekam jejak pengesahan Direktur.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-stamp mr-1"></i> Sahkan Pendanaan
                    </button>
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
        $("#table-pengesahan").DataTable({
            "language": { "emptyTable": "Tidak ada proposal yang menunggu pengesahan." }
        });
    });
</script>
@endpush
