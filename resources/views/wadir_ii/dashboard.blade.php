@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Persetujuan Pendanaan PT</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Antrean Persetujuan</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Verifikasi Anggaran</h2>
        <p class="section-lead">Daftar proposal yang telah disetujui LPPM dan menunggu proses verifikasi anggaran untuk persetujuan pendanaan.</p>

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
                <h4>Menunggu Persetujuan Direktur</h4>
                <div class="card-header-action">
                    <span class="badge badge-primary">{{ $antrean->count() }} Permohonan</span>
                </div>
            </div>
            <div class="card-body">
                @if($antrean->isEmpty())
                    <div class="empty-state p-5 text-center">
                        <div class="empty-state-icon bg-info text-white" style="width: 80px; height: 80px; line-height: 80px; border-radius: 50%; margin: 0 auto 20px; font-size: 40px; border: var(--neu-border) !important; box-shadow: 3px 3px 0 var(--neu-black) !important; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <h2 class="font-weight-bold h4 text-dark mb-2">Semua Persetujuan Selesai</h2>
                        <p class="lead text-muted text-small mb-0">Tidak ada permohonan persetujuan pendanaan PT yang menunggu persetujuan saat ini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-md" id="table-dashboard">
                            <thead>
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Pengusul</th>
                                    <th>Judul & Jenis</th>
                                    <th>Dana PT</th>
                                    <th>Status</th>
                                    <th>Tinjau Dokumen</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($antrean as $index => $a)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $a->user->name }}</strong><br>
                                        <small class="text-muted">{{ $a->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $a->user->nidn }}</small>
                                        @if($a->file_mou)
                                            <br>
                                            <a href="{{ route('berkas.lihat', $a->file_mou) }}" target="_blank" class="badge badge-info mt-1" style="font-size: 10px;">
                                                <i class="fas fa-handshake"></i> Surat MOU
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-weight-600">{{ $a->judul }}</span><br>
                                        <span class="badge badge-light text-small px-2 py-0 border border-primary text-primary">
                                            {{ ucfirst($a->jenis) }}
                                        </span>
                                        @if($a->catatan)
                                            <div class="mt-1"><small class="text-info"><strong>Catatan LPPM:</strong> {{ $a->catatan }}</small></div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="badge badge-warning shadow-sm font-weight-bold">
                                            Rp {{ number_format($a->dana_pt, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm" role="group">
                                            {{-- Link Google Drive untuk Verifikasi Berkas --}}
                                            @if($a->gdrive_link)
                                                <a href="{{ $a->gdrive_link }}" target="_blank" class="btn btn-info btn-sm neu-btn-sm" style="padding: 5px 12px !important; font-size: 11px !important;" title="Buka Google Drive">
                                                    <i class="fab fa-google-drive"></i> Drive
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-secondary neu-btn-sm" style="padding: 5px 12px !important; font-size: 11px !important;" disabled title="Link Drive Kosong">
                                                    <i class="fab fa-google-drive"></i>
                                                </button>
                                            @endif

                                            {{-- PDF Dokumen Terkait --}}
                                            @if($a->jenis == 'penelitian')
                                                <a href="{{ route('proposal.cetakF1', $a->id) }}" target="_blank" class="btn btn-outline-danger btn-sm neu-btn-sm" style="padding: 5px 12px !important; font-size: 11px !important;" title="Tinjau F1">
                                                    <i class="fas fa-file-pdf"></i> F1
                                                </a>
                                            @else
                                                <a href="{{ route('proposal.cetakF2', $a->id) }}" target="_blank" class="btn btn-outline-danger btn-sm neu-btn-sm" style="padding: 5px 12px !important; font-size: 11px !important;" title="Tinjau F2">
                                                    <i class="fas fa-file-pdf"></i> F2
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center" style="gap: 5px;">
                                            <button type="button" class="btn btn-primary btn-sm neu-btn-sm" 
                                                style="padding: 6px 12px !important; font-size: 11px !important;"
                                                data-toggle="modal" data-target="#modalProses{{ $a->id }}">
                                                <i class="fas fa-tasks"></i> Proses
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Modal Proses Wadir II --}}
@foreach($antrean as $a)
<div class="modal fade" id="modalProses{{ $a->id }}" tabindex="-1" role="dialog" data-backdrop="false" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-lg border-0">
            <form action="{{ route('wadir_ii.proses', $a->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-tasks mr-2"></i>Proses Persetujuan Pendanaan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    {{-- Info Proposal --}}
                    <div class="p-3 mb-3 rounded" style="background: #f8f9fa; border-left: 4px solid #4e73df;">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="small text-muted font-weight-bold mb-1">JUDUL PROPOSAL</div>
                                <div class="font-weight-bold text-dark">{{ $a->judul }}</div>
                                <small class="text-muted">
                                    <i class="fas fa-user mr-1"></i>{{ $a->user->name }} &bull;
                                    <span class="badge badge-info">{{ ucfirst($a->jenis) }}</span>
                                    @if($a->anggaranRincian)
                                        &bull; <span class="badge badge-success">Sumber: {{ $a->anggaranRincian->nama_rincian }}</span>
                                    @endif
                                </small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="small text-muted font-weight-bold mb-1">DANA PT DIAJUKAN</div>
                                <div class="h5 text-warning font-weight-bold mb-0">Rp {{ number_format($a->dana_pt, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Sumber alokasi LPPM (info) --}}
                    @if($a->anggaranRincian)
                        <div class="alert alert-success py-2 mb-3">
                            <small><i class="fas fa-chart-pie mr-1"></i>
                            <strong>Sumber alokasi LPPM:</strong> {{ $a->anggaranRincian->nama_rincian }}
                            (Sisa anggaran: Rp {{ number_format($a->anggaranRincian->sisa, 0, ',', '.') }})</small>
                        </div>
                    @else
                        <div class="alert alert-warning py-2 mb-3">
                            <small><i class="fas fa-exclamation-triangle mr-1"></i>LPPM belum memilih sumber alokasi anggaran untuk proposal ini.</small>
                        </div>
                    @endif

                    {{-- Input dana yang disetujui --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Dana yang Disetujui <span class="text-muted small">(opsional, default = penuh)</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="text" name="dana_disetujui" class="form-control input-rupiah"
                                placeholder="{{ number_format($a->dana_pt, 0, ',', '.') }}"
                                value="{{ number_format($a->dana_pt, 0, ',', '.') }}"
                                data-raw="{{ $a->dana_pt }}">
                        </div>
                        <small class="text-muted">Kosongkan atau isi jumlah yang disetujui. Jika disetujui penuh, biarkan sesuai pengajuan.</small>
                    </div>

                    {{-- Riwayat komentar --}}
                    @if($a->komentar_thread && is_array($a->komentar_thread) && count($a->komentar_thread) > 0)
                        <div class="mb-3">
                            <label class="font-weight-bold text-dark mb-1">Riwayat Komentar:</label>
                            <div class="p-2 bg-light rounded border" style="max-height: 120px; overflow-y: auto;">
                                @foreach($a->komentar_thread as $komentar)
                                    <div class="mb-2">
                                        <strong class="text-{{ $komentar['pengirim'] == 'LPPM' ? 'primary' : ($komentar['pengirim'] == 'Wadir II' ? 'warning' : 'success') }}">{{ $komentar['pengirim'] }}</strong>
                                        <small class="text-muted">({{ \Carbon\Carbon::parse($komentar['waktu'])->format('d M Y H:i') }})</small><br>
                                        <span style="font-size: 0.9em;">{{ $komentar['pesan'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($a->catatan)
                        <div class="mb-3">
                            <label class="font-weight-bold text-dark mb-1">Komentar LPPM:</label>
                            <div class="p-2 bg-light rounded border">
                                <strong class="text-primary">LPPM</strong><br>
                                <span style="font-size: 0.9em;">{{ $a->catatan }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Komentar Wadir II --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Komentar Wadir II <span class="text-danger">*</span></label>
                        <textarea name="catatan_keuangan" class="form-control" rows="3" required
                            placeholder="Berikan alasan atau catatan keputusan ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="aksi" value="kembalikan" class="btn btn-warning"
                        onclick="return confirm('Kembalikan proposal ini ke LPPM untuk ditinjau ulang?')">
                        <i class="fas fa-undo mr-1"></i> Kembalikan ke LPPM
                    </button>
                    <button type="submit" name="aksi" value="setujui" class="btn btn-success">
                        <i class="fas fa-paper-plane mr-1"></i> Setujui & Teruskan ke Direktur
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<style>
    .font-weight-600 { font-weight: 600; }
    .text-small { font-size: 11px; }
    .btn-group .btn { font-size: 10px; font-weight: bold; }
    /* Menambahkan sedikit padding agar icon drive terlihat bagus */
    .fab.fa-google-drive { margin-right: 2px; }
</style>
@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $("#table-dashboard").DataTable({
            "language": {
                "emptyTable": "Tidak ada antrean persetujuan pendanaan."
            }
        });

        // Format Rupiah function
        function formatRupiah(angka) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if(ribuan){
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }

        // Apply formatting when typing
        $(document).on('keyup', '.input-rupiah', function(e) {
            $(this).val(formatRupiah($(this).val()));
            
            // Validate max value
            var max = parseInt($(this).data('max'));
            var current = parseInt($(this).val().replace(/\./g, ''));
            if(current > max) {
                $(this).val(formatRupiah(max.toString()));
            }
        });

        $('.select-aksi').on('change', function() {
            var id = $(this).data('id');
            var maxDana = $(this).data('dana');
            var val = $(this).val();
            var groupDana = $('#group_dana_' + id);
            var inputDana = $('#input_dana_' + id);

            if (val === 'ada') {
                groupDana.removeClass('d-none');
                inputDana.val(formatRupiah(maxDana.toString()));
                inputDana.prop('readonly', true);
                inputDana.prop('required', true);
            } else if (val === 'relokasi') {
                groupDana.removeClass('d-none');
                inputDana.val('');
                inputDana.prop('readonly', false);
                inputDana.prop('required', true);
            } else {
                groupDana.addClass('d-none');
                inputDana.prop('required', false);
            }
        });

        // Remove dots before submit so it saves as an integer
        $('form').on('submit', function() {
            var inputDana = $(this).find('.input-rupiah');
            if (inputDana.length > 0 && inputDana.val() != '') {
                var cleanValue = inputDana.val().replace(/\./g, '');
                inputDana.val(cleanValue);
            }
        });
    });
</script>
@endpush

