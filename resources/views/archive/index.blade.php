@extends('layouts.app')

@section('content')
<section class="section">
    {{-- ===== HEADER ===== --}}
    <div class="section-header">
        <h1><i class="fas fa-archive mr-2 text-primary"></i> Arsip LPPM (Monitoring)</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ url('/dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Arsip</div>
        </div>
    </div>

    {{-- ===== KARTU STATISTIK RINGKASAN ===== --}}
    <div class="row mb-4">
        {{-- Total Proposal --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card text-center h-100" style="border-left: 4px solid var(--neu-primary, #1e3a28) !important;">
                <div class="card-body py-3 px-2">
                    <div style="font-size: 24px; font-weight: 900;" class="text-primary">{{ $stats['total'] }}</div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;" class="text-muted">Total Proposal</div>
                </div>
            </div>
        </div>
        {{-- Penelitian --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card text-center h-100" style="border-left: 4px solid #17a2b8 !important;">
                <div class="card-body py-3 px-2">
                    <div style="font-size: 24px; font-weight: 900;" class="text-info">{{ $stats['penelitian'] }}</div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;" class="text-muted">Penelitian</div>
                </div>
            </div>
        </div>
        {{-- Pengabdian --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card text-center h-100" style="border-left: 4px solid #28a745 !important;">
                <div class="card-body py-3 px-2">
                    <div style="font-size: 24px; font-weight: 900;" class="text-success">{{ $stats['pengabdian'] }}</div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;" class="text-muted">Pengabdian</div>
                </div>
            </div>
        </div>
        {{-- Disetujui --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card text-center h-100" style="border-left: 4px solid #28a745 !important;">
                <div class="card-body py-3 px-2">
                    <div style="font-size: 24px; font-weight: 900;" class="text-success">{{ $stats['disetujui'] }}</div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;" class="text-muted">Disetujui</div>
                </div>
            </div>
        </div>
        {{-- Ditolak / Pending --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card text-center h-100" style="border-left: 4px solid #dc3545 !important;">
                <div class="card-body py-3 px-2">
                    <div style="font-size: 24px; font-weight: 900;" class="text-danger">{{ $stats['ditolak'] }}</div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;" class="text-muted">Ditolak</div>
                </div>
            </div>
        </div>
        {{-- Ada MOU --}}
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
            <div class="card text-center h-100" style="border-left: 4px solid #ffc107 !important;">
                <div class="card-body py-3 px-2">
                    <div style="font-size: 24px; font-weight: 900;" class="text-warning">{{ $stats['ada_mou'] }}</div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;" class="text-muted">Ada Surat MOU</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== TABEL ARSIP ===== --}}
    <div class="row">
        <div class="col-12">
            <div class="card neu-card">
                <div class="card-header bg-white" style="border-bottom: 3px solid var(--neu-black);">
                    <h4 style="color: var(--neu-black); font-weight: 800; font-size: 20px;">
                        <i class="fas fa-list-alt mr-2" style="color: var(--neu-primary);"></i>
                        Daftar Seluruh Pengajuan &amp; Arsip
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-1">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Detail Proposal</th>
                                    <th>Info Kerjasama</th>
                                    <th>Anggaran (Usulan vs Disetujui)</th>
                                    <th>Status Keseluruhan</th>
                                    <th>Laporan Akhir</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proposals as $p)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="font-weight-bold" style="font-size: 14px; color: #222;">{{ Str::limit($p->judul, 60) }}</span><br>
                                        <div class="mt-1">
                                            <span class="badge badge-light border border-dark text-dark mr-1">{{ ucfirst($p->jenis) }}</span>
                                            <span class="badge badge-secondary mr-1">Tahun: {{ $p->tahun }}</span>
                                        </div>
                                        <div class="mt-1" style="font-size: 12px;">
                                            <i class="fas fa-user mr-1" style="color: var(--neu-primary);"></i> <strong>{{ $p->user->name ?? '-' }}</strong> 
                                            <span class="text-muted">({{ $p->user->nidn ?? '-' }})</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($p->no_kerjasama)
                                            <span class="d-block" style="font-size: 11px; font-weight: 600; color: #333;">
                                                <i class="fas fa-file-contract mr-1" style="color: var(--neu-primary);"></i>
                                                {{ $p->no_kerjasama }}
                                            </span>
                                        @else
                                            <span class="text-muted" style="font-size: 11px;">—</span>
                                        @endif

                                        @if($p->file_mou)
                                            <span class="badge mt-1" style="background: #fff3cd; color: #856404; border: 1px solid #ffc107; font-size: 10px; padding: 3px 7px; border-radius: 5px;">
                                                <i class="fas fa-paperclip mr-1"></i>Ada MOU
                                            </span>
                                        @else
                                            <span class="badge mt-1" style="background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; font-size: 10px; padding: 3px 7px; border-radius: 5px;">
                                                <i class="fas fa-times mr-1"></i>Tanpa MOU
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-size: 12px; margin-bottom: 2px;">
                                            <span class="text-muted">Usulan:</span> <span class="font-weight-bold text-dark">Rp {{ number_format($p->dana_usulan, 0, ',', '.') }}</span>
                                        </div>
                                        <div style="font-size: 12px;">
                                            <span class="text-muted">Disetujui:</span> 
                                            @if(in_array($p->status_keuangan, ['disetujui', 'relokasi', 'menunggu_direktur', 'relokasi_disetujui_lppm', 'disahkan']))
                                                @if($p->dana_disetujui > 0)
                                                    <span class="font-weight-bold text-success">Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}</span>
                                                @else
                                                    <span class="font-weight-bold text-muted">-</span>
                                                @endif
                                            @else
                                                <span class="font-weight-bold text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        {!! $p->overall_status_badge !!}
                                    </td>
                                    <td>
                                        @if($p->status_laporan == 'disetujui')
                                            <span class="badge" style="background: var(--neu-green); color: var(--neu-black); border: 1px solid var(--neu-black);"><i class="fas fa-check mr-1"></i>Selesai</span>
                                        @elseif($p->status_laporan == 'diproses')
                                            <span class="badge" style="background: var(--neu-blue); color: var(--neu-white); border: 1px solid var(--neu-black);"><i class="fas fa-hourglass-half mr-1"></i>Diperiksa</span>
                                        @elseif($p->status_laporan == 'revisi')
                                            <span class="badge" style="background: var(--neu-orange); color: var(--neu-black); border: 1px solid var(--neu-black);"><i class="fas fa-exclamation-triangle mr-1"></i>Revisi</span>
                                        @else
                                            <span class="badge" style="background: var(--neu-light); color: #666; border: 1px solid #ddd;">Belum Ada</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- Dropdown Aksi Cetak PDF Read Only --}}
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border: 2px solid var(--neu-black); font-weight: bold; border-radius: 8px;">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" style="border: 2px solid var(--neu-black); border-radius: 8px; min-width: 210px;">

                                                {{-- BAGIAN: INFO PROPOSAL --}}
                                                <div class="dropdown-title" style="font-size: 10px; font-weight: 800; color: #666; padding: 5px 15px 2px; text-transform: uppercase; letter-spacing: .5px;">
                                                    Info Proposal
                                                </div>
                                                <div class="dropdown-item has-icon" style="font-size: 12px; pointer-events: none; color: #444;">
                                                    <i class="fas fa-calendar-alt" style="color: var(--neu-primary); width: 16px;"></i>
                                                    Tahun: <strong>{{ $p->tahun }}</strong>
                                                </div>
                                                <div class="dropdown-item has-icon" style="font-size: 12px; pointer-events: none; color: #444;">
                                                    <i class="fas fa-coins" style="color: var(--neu-green); width: 16px;"></i>
                                                    Dana: <strong>Rp {{ number_format($p->dana_usulan, 0, ',', '.') }}</strong>
                                                </div>
                                                @if($p->nomor_surat_tugas)
                                                <div class="dropdown-item has-icon" style="font-size: 12px; pointer-events: none; color: #444;">
                                                    <i class="fas fa-file-signature" style="color: var(--neu-blue); width: 16px;"></i>
                                                    ST: <strong>{{ $p->nomor_surat_tugas }}</strong>
                                                </div>
                                                @endif

                                                <div class="dropdown-divider"></div>

                                                {{-- BAGIAN: BERKAS DOSEN --}}
                                                <div class="dropdown-title" style="font-size: 10px; font-weight: 800; color: #666; padding: 5px 15px 2px; text-transform: uppercase; letter-spacing: .5px;">
                                                    Berkas Dosen
                                                </div>
                                                <a class="dropdown-item has-icon" href="{{ $p->gdrive_link }}" target="_blank">
                                                    <i class="fas fa-external-link-alt" style="color: var(--neu-blue);"></i> Buka G-Drive
                                                </a>

                                                {{-- SURAT MOU (tampil hanya jika ada file) --}}
                                                @if($p->file_mou)
                                                <a class="dropdown-item has-icon" href="{{ route('arsip.mou', $p->id) }}" target="_blank">
                                                    <i class="fas fa-handshake" style="color: var(--neu-orange);"></i>
                                                    <strong>Lihat Surat MOU</strong>
                                                </a>
                                                @endif

                                                <div class="dropdown-divider"></div>

                                                {{-- BAGIAN: CETAK DOKUMEN --}}
                                                <div class="dropdown-title" style="font-size: 10px; font-weight: 800; color: #666; padding: 5px 15px 2px; text-transform: uppercase; letter-spacing: .5px;">
                                                    Cetak Dokumen
                                                </div>
                                                <a class="dropdown-item has-icon" href="{{ route('proposal.cetakF1', $p->id) }}" target="_blank">
                                                    <i class="fas fa-file-pdf" style="color: var(--neu-red);"></i> Unduh F1
                                                </a>
                                                <a class="dropdown-item has-icon" href="{{ route('proposal.cetakF2', $p->id) }}" target="_blank">
                                                    <i class="fas fa-file-pdf" style="color: var(--neu-red);"></i> Unduh F2
                                                </a>
                                                <a class="dropdown-item has-icon" href="{{ route('proposal.cetakF3', $p->id) }}" target="_blank">
                                                    <i class="fas fa-file-pdf" style="color: var(--neu-red);"></i> Unduh Bebas Plagiat
                                                </a>

                                                {{-- BAGIAN: LAPORAN AKHIR --}}
                                                @if($p->file_laporan_akhir)
                                                <div class="dropdown-divider"></div>
                                                <div class="dropdown-title" style="font-size: 10px; font-weight: 800; color: #666; padding: 5px 15px 2px; text-transform: uppercase; letter-spacing: .5px;">
                                                    Dokumen Laporan Akhir
                                                </div>
                                                <a class="dropdown-item has-icon" href="{{ route('berkas.lihat', $p->file_laporan_akhir) }}" target="_blank">
                                                    <i class="fas fa-file-download" style="color: var(--neu-green);"></i>
                                                    <strong>Unduh Laporan Akhir</strong>
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
