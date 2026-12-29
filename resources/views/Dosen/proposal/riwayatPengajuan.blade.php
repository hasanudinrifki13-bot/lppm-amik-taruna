@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Riwayat Proposal</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Riwayat</div>
            </div>
        </div>

        <div class="section-body">
            {{-- Alert Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><span>&times;</span></button>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><span>&times;</span></button>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h4>Daftar Pengajuan Anda</h4>
                    <div class="card-header-action">
                        <a href="{{ route('proposal.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Baru
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Judul Proposal</th>
                                    <th>Jenis</th>
                                    <th>Dana Usulan</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proposals as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $p->judul }}</strong><br>
                                            <small class="text-muted">Tahun: {{ $p->tahun }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ $p->jenis == 'penelitian' ? 'Penelitian' : 'Pengabdian' }}
                                            </span>
                                        </td>
                                        <td>Rp {{ number_format($p->dana_usulan, 0, ',', '.') }}</td>
                                        <td>
                                            {{-- Status Progress Terstandarisasi --}}
                                            {!! $p->overall_status_badge !!}
                                            @if(in_array($p->status_keuangan, ['disetujui', 'relokasi']))
                                                <div class="mt-1">
                                                    <span class="badge badge-success px-2 py-1" style="font-size: 10px;">
                                                        Dana Di-ACC: Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if($p->catatan)
                                                <div class="mt-1"><small class="{{ $p->status == 'disetujui' ? 'text-success' : 'text-danger' }}"><strong>Catatan LPPM:</strong> {{ $p->catatan }}</small></div>
                                            @endif
                                            @if($p->catatan_keuangan)
                                                <div class="mt-1"><small class="{{ $p->status_keuangan == 'disetujui' ? 'text-success' : 'text-danger' }}"><strong>Catatan Wadir 2:</strong> {{ $p->catatan_keuangan }}</small></div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                {{-- Tombol Link GDrive --}}
                                                @if($p->gdrive_link)
                                                    <a href="{{ $p->gdrive_link }}" target="_blank" class="btn btn-info btn-sm" title="Buka Link GDrive">
                                                        <i class="fab fa-google-drive"></i>
                                                    </a>
                                                @else
                                                    <button class="btn btn-sm btn-secondary" disabled title="Link GDrive Tidak Ada">
                                                        <i class="fab fa-google-drive"></i>
                                                    </button>
                                                @endif

                                                {{-- Tombol Lampiran MOU (jika ada) --}}
                                                @if($p->file_mou)
                                                    <a href="{{ route('berkas.lihat', $p->file_mou) }}" target="_blank" class="btn btn-outline-info btn-sm" title="Lihat Lampiran MOU">
                                                        <i class="fas fa-handshake"></i>
                                                    </a>
                                                @endif

                                                {{-- Dropdown Cetak --}}
                                                <div class="dropdown d-inline">
                                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if ($p->jenis == 'penelitian')
                                                            <a class="dropdown-item has-icon" href="{{ route('proposal.cetakF1', $p->id) }}" target="_blank">
                                                                <i class="fas fa-file-pdf"></i> F1
                                                            </a>
                                                        @else
                                                            <a class="dropdown-item has-icon" href="{{ route('proposal.cetakF2', $p->id) }}" target="_blank">
                                                                <i class="fas fa-file-pdf"></i> F2
                                                            </a>
                                                        @endif
                                                        <a class="dropdown-item has-icon" href="{{ route('proposal.cetakF3', $p->id) }}" target="_blank">
                                                            <i class="fas fa-file-signature"></i> F3
                                                        </a>
                                                    </div>
                                                </div>

                                                {{-- Tombol Perbaiki --}}
                                                @if ($p->status == 'pending' || $p->status == 'ditolak' || $p->status == 'revisi' || $p->status_keuangan == 'revisi')
                                                    <a href="{{ route('proposal.edit', $p->id) }}" class="btn btn-warning btn-sm" title="Perbaiki">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif

                                                {{-- Tombol Riwayat Komentar --}}
                                                @if($p->komentar_thread || $p->catatan || $p->catatan_keuangan || $p->catatan_direktur)
                                                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalKomentar{{ $p->id }}" title="Riwayat Komentar">
                                                        <i class="fas fa-comments"></i>
                                                    </button>
                                                @endif

                                                {{-- Tombol Hapus (Pemicu Modal) --}}
                                                @if ($p->status_pencairan != 'selesai')
                                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalHapus{{ $p->id }}" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center p-4">Belum ada riwayat pengajuan proposal.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL KONFIRMASI HAPUS --}}
    @foreach($proposals as $p)
        @if ($p->status_pencairan != 'selesai')
            <div class="modal fade" id="modalHapus{{ $p->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle fa-3x"></i>
                            </div>
                            <p>Apakah Anda yakin ingin menghapus pengajuan:<br>
                               <strong>"{{ $p->judul }}"</strong>?
                            </p>
                            <p class="text-small text-muted">Tindakan ini akan menghapus seluruh data terkait dan tidak dapat dibatalkan.</p>
                        </div>
                        <div class="modal-footer bg-whitesmoke">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <form action="{{ route('proposal.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Ya, Hapus Pengajuan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- MODAL RIWAYAT KOMENTAR --}}
        @if($p->komentar_thread || $p->catatan || $p->catatan_keuangan || $p->catatan_direktur)
        <div class="modal fade" id="modalKomentar{{ $p->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title"><i class="fas fa-comments mr-2"></i>Riwayat Komentar</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4 pb-2 border-bottom">
                            <label class="font-weight-bold text-muted small mb-0">JUDUL PROPOSAL:</label>
                            <p class="font-weight-bold text-dark mb-0" style="line-height: 1.2;">{{ $p->judul }}</p>
                        </div>
                        <div class="activities">
                            @if($p->komentar_thread && is_array($p->komentar_thread) && count($p->komentar_thread) > 0)
                                @foreach($p->komentar_thread as $komentar)
                                    @php
                                        $bgColor = 'bg-secondary';
                                        $icon = 'fa-comment';
                                        if($komentar['pengirim'] == 'LPPM') { $bgColor = 'bg-primary'; $icon = 'fa-users'; }
                                        elseif($komentar['pengirim'] == 'Wadir II') { $bgColor = 'bg-warning'; $icon = 'fa-wallet'; }
                                        elseif($komentar['pengirim'] == 'Direktur') { $bgColor = 'bg-success'; $icon = 'fa-stamp'; }
                                    @endphp
                                    <div class="activity">
                                        <div class="activity-icon {{ $bgColor }} text-white shadow-{{ str_replace('bg-', '', $bgColor) }}">
                                            <i class="fas {{ $icon }}"></i>
                                        </div>
                                        <div class="activity-detail">
                                            <div class="mb-2">
                                                <span class="text-job text-{{ str_replace('bg-', '', $bgColor) }}">{{ $komentar['pengirim'] }}</span>
                                                <span class="bullet"></span>
                                                <a class="text-job" href="#">{{ \Carbon\Carbon::parse($komentar['waktu'])->diffForHumans() }}</a>
                                            </div>
                                            <p>{{ $komentar['pesan'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                {{-- Fallback data lama --}}
                                @if($p->catatan)
                                <div class="activity">
                                    <div class="activity-icon bg-primary text-white shadow-primary"><i class="fas fa-users"></i></div>
                                    <div class="activity-detail">
                                        <div class="mb-2"><span class="text-job text-primary">LPPM (Migrasi Data)</span></div>
                                        <p>{{ $p->catatan }}</p>
                                    </div>
                                </div>
                                @endif
                                @if($p->catatan_keuangan)
                                <div class="activity">
                                    <div class="activity-icon bg-warning text-white shadow-warning"><i class="fas fa-wallet"></i></div>
                                    <div class="activity-detail">
                                        <div class="mb-2"><span class="text-job text-warning">Wadir II (Migrasi Data)</span></div>
                                        <p>{{ $p->catatan_keuangan }}</p>
                                    </div>
                                </div>
                                @endif
                                @if($p->catatan_direktur)
                                <div class="activity">
                                    <div class="activity-icon bg-success text-white shadow-success"><i class="fas fa-stamp"></i></div>
                                    <div class="activity-detail">
                                        <div class="mb-2"><span class="text-job text-success">Direktur (Migrasi Data)</span></div>
                                        <p>{{ $p->catatan_direktur }}</p>
                                    </div>
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endforeach
@endsection

@push('scripts')
    <script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#table-1").DataTable({
                "language": {
                    "emptyTable": "Belum ada riwayat pengajuan proposal."
                }
            });
        });
    </script>
@endpush
