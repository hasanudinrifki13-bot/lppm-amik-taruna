@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Riwayat Surat Tugas</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Riwayat Surat Tugas</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Riwayat Surat Tugas Selesai</h2>
        <p class="section-lead">Daftar surat tugas yang telah diterbitkan dan memiliki nomor surat resmi.</p>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="card card-success">
            <div class="card-header">
                <h4><i class="fas fa-history mr-2"></i> Daftar Surat Tugas Diterbitkan</h4>
            </div>
            <div class="card-body">
                @if($riwayat->isEmpty())
                    <div class="empty-state p-5 text-center">
                        <div class="empty-state-icon bg-success text-white" style="width: 80px; height: 80px; line-height: 80px; border-radius: 50%; margin: 0 auto 20px; font-size: 40px; border: var(--neu-border) !important; box-shadow: 3px 3px 0 var(--neu-black) !important; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fas fa-history"></i>
                        </div>
                        <h2 class="font-weight-bold h4 text-dark mb-2">Belum Ada Riwayat</h2>
                        <p class="lead text-muted text-small mb-0">Tidak ada riwayat surat tugas yang telah diterbitkan saat ini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="table-1">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Pengusul</th>
                                    <th>Judul Proposal</th>
                                    <th>Sumber Dana</th>
                                    <th>Nomor Surat Tugas</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat as $index => $r)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="user-info">
                                                    <span class="font-weight-bold d-block text-dark">{{ $r->user->name }}</span>
                                                    <small class="text-muted"><i class="fas fa-id-card mr-1"></i> {{ $r->user->nidn }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-truncate font-weight-bold" style="max-width: 250px; display: inline-block;">{{ $r->judul }}</span></td>
                                        <td>
                                            @if ($r->dana_pt > 0)
                                                <span class="badge badge-primary mb-1">Dana PT</span>
                                            @endif
                                            @if ($r->dana_mandiri > 0)
                                                <span class="badge badge-info mb-1">Mandiri</span>
                                            @endif
                                            @if ($r->dana_hibah > 0)
                                                <span class="badge badge-success mb-1">Hibah</span>
                                            @endif
                                            @if ($r->dana_pt == 0 && $r->dana_mandiri == 0 && $r->dana_hibah == 0)
                                                <span class="badge badge-secondary mb-1">Tidak Ada</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ $r->nomor_surat_tugas }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-warning btn-sm neu-btn-sm" data-toggle="modal"
                                                        data-target="#modalProses{{ $r->id }}" title="Edit Surat">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a href="{{ route('admin.surat.cetak', $r->id) }}"
                                                   class="btn btn-danger btn-sm neu-btn-sm" target="_blank">
                                                    <i class="fas fa-file-pdf"></i> Cetak
                                                </a>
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

{{-- Modal Edit Nomor Surat --}}
@foreach ($riwayat as $r)
    <div class="modal fade" id="modalProses{{ $r->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-file-signature mr-2"></i> Konfigurasi Surat Tugas</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form action="{{ route('admin.surat.store', $r->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nomor Surat Tugas</label>
                                    <input type="text" name="nomor_surat_tugas" class="form-control"
                                           value="{{ $r->nomor_surat_tugas }}"
                                           placeholder="Contoh: 038Y/G.04/AMIK_YPKK/II/2026" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nama Ketua LPPM (Penandatangan)</label>
                                    <input type="text" name="nama_penandatangan" class="form-control bg-light"
                                           value="{{ $ketuaLppm ? $ketuaLppm->name : 'Kiky Zulkifli, S.Pd., M.Akun.' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">NIDN / NUPTK Penandatangan</label>
                                    <input type="text" name="nidn_penandatangan" class="form-control bg-light"
                                           value="{{ $ketuaLppm ? $ketuaLppm->nidn : '0709029501' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Tanggal Mulai Pelaksanaan <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control input-tanggal-mulai" data-id="{{ $r->id }}" data-jangkawaktu="{{ $r->jangka_waktu }}">
                                    <small class="text-info mt-1 d-block"><i class="fas fa-info-circle"></i> Lama kegiatan: {{ $r->jangka_waktu }} Bulan</small>
                                    
                                    <input type="hidden" name="tanggal_pelaksanaan_tugas" id="tanggal_pelaksanaan_tugas_{{ $r->id }}" value="{{ $r->tanggal_pelaksanaan_tugas }}" required>
                                    <div class="mt-2 font-weight-bold text-primary" id="display_tanggal_{{ $r->id }}">
                                        {!! $r->tanggal_pelaksanaan_tugas ? '<i class="fas fa-calendar-check mr-1"></i> ' . $r->tanggal_pelaksanaan_tugas : 'Silakan pilih tanggal mulai...' !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Tempat Pelaksanaan <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_pelaksanaan_tugas" class="form-control"
                                           value="{{ $r->tempat_pelaksanaan_tugas }}"
                                           placeholder="Cth: AMIK Taruna Probolinggo" required>
                                </div>
                            </div>

                            {{-- Info Panel Verifikasi Digital --}}
                            <div class="col-md-12">
                                <div class="alert alert-info d-flex align-items-center">
                                    <div class="alert-icon"><i class="fas fa-qrcode fa-2x"></i></div>
                                    <div class="alert-body ml-3">
                                        <h6 class="alert-title">Validasi QR Code Otomatis</h6>
                                        Sistem akan membuat QR Code verifikasi digital secara otomatis saat dokumen dicetak.
                                        Fitur unggah TTD manual sudah dinonaktifkan untuk mendukung keamanan dokumen digital.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary shadow-primary">Simpan Perubahan</button>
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
        $("#table-1").DataTable({
            "language": {
                "emptyTable": "Belum ada riwayat surat tugas yang diterbitkan saat ini."
            }
        });

        function formatIndoDate(dateObj) {
            const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            return dateObj.getDate() + ' ' + months[dateObj.getMonth()] + ' ' + dateObj.getFullYear();
        }

        $('.input-tanggal-mulai').on('change', function() {
            var id = $(this).data('id');
            var startDateStr = $(this).val();
            if (!startDateStr) return;

            var jangkaWaktu = parseInt($(this).data('jangkawaktu'));
            
            var startDate = new Date(startDateStr);
            var endDate = new Date(startDate);
            endDate.setMonth(endDate.getMonth() + jangkaWaktu);

            var formattedString = formatIndoDate(startDate) + ' – ' + formatIndoDate(endDate);
            
            $('#tanggal_pelaksanaan_tugas_' + id).val(formattedString);
            $('#display_tanggal_' + id).html('<i class="fas fa-calendar-check mr-1"></i> ' + formattedString);
        });
    });
</script>
@endpush
