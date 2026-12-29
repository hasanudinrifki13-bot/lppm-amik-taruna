@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Verifikasi Proposal (LPPM)</h1>
    </div>

    <div class="section-body">
        <div class="card card-primary">
            <div class="card-header">
                <h4>Daftar Usulan Masuk</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-verifikasi">
                        <thead>
                            <tr>
                                <th>Dosen Pengaju</th>
                                <th>Judul & Jenis</th>
                                <th>Dana Usulan</th>
                                <th class="text-center">Tinjau Dokumen</th>
                                <th>Status Progress</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proposals as $p)
                            <tr>
                                <td>
                                    {{ $p->user->name }}<br>
                                    <small class="text-muted">{{ $p->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $p->user->nidn }}</small>
                                </td>
                                <td>
                                    <strong>{{ $p->judul }}</strong><br>
                                    <span class="badge badge-info">{{ ucfirst($p->jenis) }}</span>
                                </td>
                                <td>Rp {{ number_format($p->dana_usulan, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        {{-- Link Google Drive --}}
                                        @if($p->gdrive_link)
                                            <a href="{{ $p->gdrive_link }}" target="_blank" class="btn btn-info btn-sm" title="Buka Google Drive">
                                                <i class="fab fa-google-drive"></i> Drive
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled title="Link Drive Kosong">
                                                <i class="fab fa-google-drive"></i> Drive
                                            </button>
                                        @endif

                                        {{-- PDF Cetak F1/F2 --}}
                                        @if($p->jenis == 'penelitian')
                                            <a href="{{ route('proposal.cetakF1', $p->id) }}" target="_blank" class="btn btn-outline-danger btn-sm" title="Cetak F1">
                                                <i class="fas fa-file-pdf"></i> F1
                                            </a>
                                        @else
                                            <a href="{{ route('proposal.cetakF2', $p->id) }}" target="_blank" class="btn btn-outline-danger btn-sm" title="Cetak F2">
                                                <i class="fas fa-file-pdf"></i> F2
                                            </a>
                                        @endif

                                        {{-- PDF Cetak F3 --}}
                                        <a href="{{ route('proposal.cetakF3', $p->id) }}" target="_blank" class="btn btn-outline-warning btn-sm" title="Cetak F3">
                                            <i class="fas fa-file-pdf"></i> F3
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    {!! $p->overall_status_badge !!}
                                    @if(in_array($p->status_keuangan, ['disetujui', 'relokasi', 'menunggu_direktur', 'relokasi_disetujui_lppm', 'disahkan']))
                                        @if($p->dana_disetujui > 0)
                                            <div class="mt-1">
                                                <span class="badge badge-success px-2 py-1" style="font-size: 10px;">
                                                    Dana Di-ACC: Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column" style="gap: 5px;">
                                        @if($p->status_keuangan == 'relokasi')
                                            <button class="btn btn-warning btn-sm font-weight-bold text-nowrap" data-toggle="modal" data-target="#modalVerifikasi{{ $p->id }}">
                                                <i class="fas fa-random mr-1"></i> Konfirmasi Relokasi
                                            </button>
                                        @else
                                            <button class="btn btn-primary btn-sm text-nowrap" data-toggle="modal" data-target="#modalVerifikasi{{ $p->id }}">
                                                <i class="fas fa-search mr-1"></i> Verifikasi
                                            </button>
                                        @endif

                                        @if($p->catatan || $p->catatan_keuangan || $p->catatan_direktur)
                                            <button class="btn btn-info btn-sm text-nowrap" data-toggle="modal" data-target="#modalKomentar{{ $p->id }}">
                                                <i class="fas fa-comments mr-1"></i> Riwayat Komentar
                                            </button>
                                        @endif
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
</section>

{{-- Modal Verifikasi / Konfirmasi Relokasi --}}
@foreach($proposals as $p)
<div class="modal fade" id="modalVerifikasi{{ $p->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

        @if($p->status_keuangan == 'relokasi')
        {{-- ===== MODE: KONFIRMASI RELOKASI DARI WADIR II ===== --}}
        <form action="{{ route('lppm.konfirmasi_relokasi', $p->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-random mr-2"></i>Konfirmasi Relokasi Anggaran</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning border" style="border-left:4px solid #ffc107 !important;">
                    <strong><i class="fas fa-exclamation-triangle mr-1"></i>Wadir II Menawarkan Relokasi Anggaran</strong>
                    <p class="mb-0 mt-1 small">Wadir II tidak dapat menyediakan dana PT penuh yang diajukan. Berikut adalah tawaran relokasi anggaran yang perlu dikonfirmasi oleh LPPM.</p>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="font-weight-bold text-muted small">JUDUL PROPOSAL</label>
                        <p class="font-weight-bold">{{ $p->judul }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-muted small">DOSEN PENGUSUL</label>
                        <p>{{ $p->user->name }}</p>
                    </div>
                </div>

                <div class="row text-center mb-3">
                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-body py-2">
                                <div class="text-muted small font-weight-bold">DANA PT DIAJUKAN</div>
                                <div class="h5 text-warning font-weight-bold mb-0 mt-1">
                                    Rp {{ number_format($p->dana_pt, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body py-2">
                                <div class="text-muted small font-weight-bold">DANA DITAWARKAN WADIR II</div>
                                <div class="h5 text-success font-weight-bold mb-0 mt-1">
                                    Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-danger">
                            <div class="card-body py-2">
                                <div class="text-muted small font-weight-bold">SELISIH</div>
                                <div class="h5 text-danger font-weight-bold mb-0 mt-1">
                                    Rp {{ number_format($p->dana_pt - $p->dana_disetujui, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($p->catatan_keuangan)
                    <div class="form-group">
                        <label class="font-weight-bold">Catatan Wadir II</label>
                        <div class="p-2 bg-light border rounded">
                            <small>{{ $p->catatan_keuangan }}</small>
                        </div>
                    </div>
                @endif

                <hr>
                <div class="form-group">
                    <label class="font-weight-bold">Catatan LPPM (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2"
                        placeholder="Berikan keterangan terkait keputusan konfirmasi relokasi ini..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-whitesmoke">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" name="aksi_relokasi" value="tolak_relokasi" class="btn btn-danger">
                    <i class="fas fa-times mr-1"></i>Tolak Relokasi
                </button>
                <button type="submit" name="aksi_relokasi" value="setuju_relokasi" class="btn btn-success">
                    <i class="fas fa-check mr-1"></i>Setuju Relokasi → Teruskan ke Direktur
                </button>
            </div>
        </form>

        @else
        {{-- ===== MODE: VERIFIKASI NORMAL (SETUJUI / TOLAK PROPOSAL) ===== --}}
        <form action="{{ route('lppm.approve', $p->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Form Verifikasi LPPM</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                {{-- Alert Info Jika Sedang di Tahap Keuangan --}}
                @if($p->status == 'disetujui' && !in_array($p->status_keuangan, ['pending', 'menunggu']))
                    <div class="alert alert-light border">
                        <strong>Status Saat Ini:</strong> Proposal sudah Anda setujui dan sedang dalam proses pendanaan.
                        {!! $p->statusKeuanganLabel !!}
                    </div>
                @endif

                <div class="form-group">
                    <label class="font-weight-bold">Judul Usulan:</label>
                    <p class="text-primary mb-1">{{ $p->judul }}</p>

                    {{-- Informasi Kerjasama / MOU --}}
                    @if($p->no_kerjasama)
                        <div class="alert alert-info py-2 mt-2 mb-2">
                            <small><i class="fas fa-handshake mr-1"></i> <strong>No. Kerjasama:</strong> {{ $p->no_kerjasama }}</small>
                            @if($p->file_mou)
                                <a href="{{ route('berkas.lihat', $p->file_mou) }}" target="_blank" class="btn btn-xs btn-outline-info ml-2" style="font-size:0.75rem; padding:2px 8px;">
                                    <i class="fas fa-file-alt"></i> Lihat MOU
                                </a>
                            @endif
                        </div>
                    @endif

                    {{-- Tombol Drive di dalam Modal --}}
                    @if($p->gdrive_link)
                        <a href="{{ $p->gdrive_link }}" target="_blank" class="btn btn-sm btn-info btn-block mt-2">
                            <i class="fab fa-google-drive"></i> Buka Berkas di Google Drive
                        </a>
                    @else
                        <div class="alert alert-warning py-2 mt-2">
                            <small><i class="fas fa-exclamation-circle"></i> Dosen belum melampirkan link Drive.</small>
                        </div>
                    @endif
                </div>

                @if($p->catatan_keuangan || in_array($p->status_keuangan, ['menunggu_direktur', 'relokasi_disetujui_lppm', 'disahkan', 'dikembalikan_lppm']))
                    <div class="form-group">
                        <label class="font-weight-bold text-success">
                            <i class="fas fa-university mr-1"></i>Info Keuangan Wadir II:
                        </label>
                        @if($p->dana_disetujui > 0)
                            <div class="p-2 border rounded bg-light mb-1">
                                <strong>Dana Disetujui Wadir II:</strong>
                                <span class="text-success font-weight-bold">Rp {{ number_format($p->dana_disetujui, 0, ',', '.') }}</span>
                                <span class="ml-2 text-muted">(dari Rp {{ number_format($p->dana_pt, 0, ',', '.') }} yang diajukan)</span>
                            </div>
                        @endif
                        @if($p->catatan_keuangan)
                            <div class="p-2 border rounded bg-light text-small">
                                <strong>Catatan Wadir II:</strong> {{ $p->catatan_keuangan }}
                            </div>
                        @endif
                    </div>
                @endif

                {{-- PILIH SUMBER ALOKASI ANGGARAN (hanya jika proposal pakai dana PT dan bukan minta relokasi) --}}
                @if($p->dana_pt > 0 && isset($rincianAnggaran) && $rincianAnggaran->isNotEmpty())
                    <div class="form-group" id="group-alokasi-{{ $p->id }}">
                        <label class="font-weight-bold text-primary">
                            <i class="fas fa-chart-pie mr-1"></i>Sumber Alokasi Anggaran LPPM
                            <span class="text-danger wajib-alokasi">*</span>
                            <small class="text-muted">(tidak diperlukan jika minta relokasi)</small>
                        </label>
                        <select name="anggaran_rincian_id" class="form-control select-alokasi" id="select-alokasi-{{ $p->id }}">
                            <option value="">-- Pilih kategori sumber dana --</option>
                            @foreach($rincianAnggaran as $rincian)
                                <option value="{{ $rincian->id }}"
                                    {{ $p->anggaran_rincian_id == $rincian->id ? 'selected' : '' }}>
                                    {{ $rincian->nama_rincian }}
                                    (Sisa: Rp {{ number_format($rincian->sisa, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Pilih kategori anggaran LPPM yang akan digunakan untuk mendanai proposal ini.</small>
                    </div>
                @elseif($p->dana_pt > 0)
                    <div class="alert alert-warning py-2">
                        <small><i class="fas fa-exclamation-triangle mr-1"></i>
                        Belum ada rincian anggaran LPPM untuk tahun ini. Silakan hubungi Wadir II untuk membuat pemetaan.</small>
                    </div>
                @else
                    <div class="alert alert-success py-2">
                        <i class="fas fa-money-bill-wave mr-1"></i> 
                        <strong>Full Dana Mandiri:</strong> Rp {{ number_format($p->dana_mandiri, 0, ',', '.') }}. (Proposal ini tidak memotong anggaran institusi/PT).
                    </div>
                @endif

                <div class="form-group">
                    <label>Komentar Tambahan LPPM (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3"
                        placeholder="Ketik balasan atau catatan baru di sini..."></textarea>
                    <small class="text-muted">Komentar ini akan ditambahkan ke riwayat percakapan.</small>
                </div>
            </div>
            <div class="modal-footer bg-whitesmoke">
                <button type="submit" name="action" value="tolak" class="btn btn-danger">
                    <i class="fas fa-times mr-1"></i>Tolak Usulan
                </button>
                <button type="button" class="btn btn-warning btn-minta-relokasi" data-id="{{ $p->id }}">
                    <i class="fas fa-random mr-1"></i>Minta Relokasi Wadir II
                </button>
                <button type="submit" name="action" value="setuju" class="btn btn-success btn-setujui" data-id="{{ $p->id }}">
                    <i class="fas fa-check mr-1"></i>Setujui Usulan
                </button>
            </div>
        </form>
        @endif

    </div>
</div>
@endforeach

{{-- Modal Riwayat Komentar --}}
@foreach($proposals as $p)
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
                        {{-- Fallback untuk data lama (sebelum ada komentar_thread) --}}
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
@endforeach

@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $("#table-verifikasi").DataTable({
            "language": {
                "emptyTable": "Belum ada usulan masuk."
            }
        });

        // Tombol "Minta Relokasi Wadir II"
        // Nonaktifkan required pada select sumber alokasi, lalu submit dengan action=minta_relokasi
        $(document).on('click', '.btn-minta-relokasi', function() {
            var id = $(this).data('id');
            var form = $(this).closest('form');

            // Nonaktifkan required pada select sumber alokasi (tidak diperlukan saat relokasi)
            form.find('.select-alokasi').prop('required', false).val('');

            // Tambahkan hidden input action=minta_relokasi
            form.find('input[name="action"]').remove();
            form.append('<input type="hidden" name="action" value="minta_relokasi">');

            form.submit();
        });

        // Tombol "Setujui Usulan" — pastikan required berlaku kembali jika ada select
        $(document).on('click', '.btn-setujui', function() {
            var form = $(this).closest('form');
            var selectAlokasi = form.find('.select-alokasi');

            // Jika ada dropdown sumber alokasi dan proposal pakai dana PT, wajib pilih
            if (selectAlokasi.length > 0 && selectAlokasi.val() === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Sumber Alokasi',
                    text: 'Proposal ini menggunakan Dana PT. Silakan pilih sumber alokasi anggaran terlebih dahulu, atau gunakan "Minta Relokasi" jika ingin meminta Wadir II menyesuaikan.',
                    confirmButtonColor: '#6777ef'
                });
                return false; // cegah submit
            }
        });
    });
</script>
@endpush
