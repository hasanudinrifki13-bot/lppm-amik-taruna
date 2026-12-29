@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Monitoring Riwayat Proposal</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Monitoring</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Seluruh Pengajuan Dosen</h2>
        <p class="section-lead">Halaman ini digunakan oleh LPPM untuk memantau progres penelitian dan pengabdian secara real-time.</p>

        <div class="card card-info">
            <div class="card-header">
                <h4>Data Arsip & Progres</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-monitoring">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Dosen Pengaju</th>
                                <th>Judul Proposal</th>
                                <th>Tahun</th>
                                <th>Status Terakhir</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposals as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $p->user->name }}</strong><br>
                                    <small class="text-muted">{{ $p->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $p->user->nidn }}</small>
                                </td>
                                <td>
                                    {{ $p->judul }}<br>
                                    <span class="badge badge-light text-small">{{ ucfirst($p->jenis) }}</span>
                                </td>
                                <td>{{ $p->tahun }}</td>
                                <td>
                                    {{-- Logika Badge Status untuk LPPM --}}
                                    @if($p->status_laporan == 'disetujui')
                                        <div class="badge badge-success">Selesai (Laporan ACC)</div>
                                    @elseif($p->status_pencairan == 'selesai')
                                        <div class="badge badge-info shadow-sm">Pelaksanaan</div>
                                    @elseif($p->status == 'ditolak')
                                        <div class="badge badge-danger">Ditolak</div>
                                    @elseif($p->status_keuangan == 'relokasi')
                                        <div class="badge badge-warning"><i class="fas fa-random mr-1"></i>Relokasi Anggaran</div>
                                    @elseif($p->status == 'disetujui')
                                        <div class="badge badge-primary">Menunggu Wadir 2</div>
                                    @else
                                        <div class="badge badge-warning">Verifikasi Awal</div>
                                    @endif
                                    @if(in_array($p->status_keuangan, ['disetujui', 'relokasi']))
                                        <div class="mt-1">
                                            <span class="badge badge-success px-2 py-1" style="font-size: 10px;">
                                                Dana Di-ACC: Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Hanya Tombol Pantau Logbook --}}
                                    @if($p->status_pencairan == 'selesai' || $p->status_laporan == 'disetujui')
                                        <a href="{{ route('lppm.monitoring.logbook', $p->id) }}" class="btn btn-primary btn-sm has-icon">
                                            <i class="fas fa-tasks"></i> Pantau Logbook
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled title="Logbook belum tersedia sebelum dana disetujui">
                                            <i class="fas fa-lock"></i> Logbook
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data riwayat yang dapat dimonitor.</td>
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
    $(document).ready(function() {
        // Jika Anda menggunakan DataTables untuk mempermudah pencarian
        if ($("#table-monitoring").length) {
            $("#table-monitoring").DataTable({
                "language": {
                    "emptyTable": "Belum ada data riwayat yang dapat dimonitor."
                }
            });
        }
    });
</script>
@endpush
