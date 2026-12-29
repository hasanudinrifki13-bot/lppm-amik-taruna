@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <div class="section-header-back">
            <a href="{{ route('dosen.pelaksanaan.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
        <h1>Detail Catatan Kegiatan</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item"><a href="{{ route('dosen.pelaksanaan.index') }}">Pelaksanaan</a></div>
            <div class="breadcrumb-item">Logbook</div>
        </div>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>Informasi Proposal</h4>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6>{{ $proposal->judul }}</h6>
                                <p class="text-muted mb-0">Nomor Surat Tugas: <strong>{{ $proposal->nomor_surat_tugas }}</strong></p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex flex-wrap align-items-center justify-content-md-end" style="gap: 15px;">
                                    @php
                                        $total_capaian = min($proposal->pelaksanaans->sum('capaian'), 100);
                                    @endphp
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <div style="width: 140px; height: 35px; background-color: var(--neu-white); border: 2.5px solid var(--neu-black); border-radius: 8px; box-shadow: 3px 3px 0px #0d0d0d; overflow: hidden; position: relative; display: flex; align-items: center;">
                                            <div style="width: {{ $total_capaian }}%; height: 100%; background-color: var(--neu-green); border-right: {{ $total_capaian > 0 ? '2.5px solid var(--neu-black)' : 'none' }}; transition: width 0.5s ease;"></div>
                                            <div style="position: absolute; width: 100%; text-align: center; font-weight: 800; font-size: 11px; color: var(--neu-black); z-index: 10; font-family: 'Space Grotesk', sans-serif;">
                                                CAPAIAN: {{ $total_capaian }}%
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{ route('dosen.pelaksanaan.pdf', $proposal->id) }}" target="_blank" class="btn btn-warning icon-left" style="margin: 0; padding: 8px 16px !important;">
                                        <i class="fas fa-file-pdf"></i> Export PDF
                                    </a>
                                    <button class="btn btn-success icon-left" data-toggle="modal" data-target="#modalTambahKegiatan" style="margin: 0; padding: 8px 16px !important;">
                                        <i class="fas fa-plus"></i> Tambah Catatan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Riwayat Logbook Pelaksanaan</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-logbook-dosen">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Uraian Kegiatan</th>
                                <th>Capaian</th>
                                <th class="text-center">Dokumentasi</th>
                                <th>Komentar LPPM</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposal->pelaksanaans as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td><span class="badge badge-outline-secondary">{{ $item->jenis }}</span></td>
                                <td>{{ Str::limit($item->uraian, 50) }}</td>
                                <td>{{ $item->capaian }}%</td>
                                <td class="text-center">
                                    @if($item->foto)
                                        <a href="{{ route('berkas.lihat', $item->foto) }}" target="_blank">
                                            <img src="{{ route('berkas.lihat', $item->foto) }}" width="50" class="img-thumbnail">
                                        </a>
                                    @else
                                        <small class="text-muted">No Photo</small>
                                    @endif
                                </td>
                                <td>
                                    @if($item->komentar_lppm)
                                        <span class="text-primary font-weight-bold"><i class="fas fa-comment-dots mr-1"></i> {{ $item->komentar_lppm }}</span>
                                    @else
                                        <small class="text-muted">Belum ada komentar</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex" style="gap: 5px;">
                                        <button class="btn btn-warning btn-sm btn-edit-logbook"
                                            data-id="{{ $item->id }}"
                                            data-tanggal="{{ $item->tanggal }}"
                                            data-jenis="{{ $item->jenis }}"
                                            data-uraian="{{ $item->uraian }}"
                                            data-capaian="{{ $item->capaian }}"
                                            data-kendala="{{ $item->kendala }}"
                                            data-foto="{{ $item->foto ? route('berkas.lihat', $item->foto) : '' }}"
                                            data-url="{{ route('dosen.pelaksanaan.update', $item->id) }}"
                                            title="Edit Catatan">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-delete-logbook"
                                            data-id="{{ $item->id }}"
                                            data-url="{{ route('dosen.pelaksanaan.destroy', $item->id) }}"
                                            title="Hapus Catatan">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center p-5 text-muted">Belum ada catatan kegiatan. Silakan klik tombol "Tambah Catatan".</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalTambahKegiatan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('dosen.pelaksanaan.store', $proposal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Form Catatan Kegiatan & Dokumentasi</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="input-tanggal" class="form-control" required>
                                <small class="text-muted">Tanggal tidak boleh melebihi hari ini.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Kegiatan</label>
                                <select name="jenis" class="form-control">
                                    <option value="Rutin">Rutin</option>
                                    <option value="Insidental">Insidental</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Uraian Kegiatan / Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="uraian" class="form-control" rows="3" placeholder="Apa saja yang dilakukan?" required></textarea>
                    </div>

                    @php
                        $sisa_capaian = max(0, 100 - $proposal->pelaksanaans->sum('capaian'));
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Persentase Capaian (%)</label>
                                <input type="number" name="capaian" class="form-control" min="0" max="{{ $sisa_capaian }}" placeholder="0-{{ $sisa_capaian }}">
                                <small class="text-muted d-block mt-1">Sisa capaian maksimal: <strong>{{ $sisa_capaian }}%</strong></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kendala (Jika ada)</label>
                                <input type="text" name="kendala" class="form-control" placeholder="Hambatan saat pelaksanaan">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Foto Dokumentasi</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, JPEG. Maks 2MB.</small>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT LOGBOOK --}}
<div class="modal fade" id="modalEditKegiatan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="" method="POST" id="form-edit-logbook" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Catatan Kegiatan & Dokumentasi</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="edit-tanggal" class="form-control" required>
                                <small class="text-muted">Tanggal tidak boleh melebihi hari ini.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Kegiatan</label>
                                <select name="jenis" id="edit-jenis" class="form-control">
                                    <option value="Rutin">Rutin</option>
                                    <option value="Insidental">Insidental</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Uraian Kegiatan / Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="uraian" id="edit-uraian" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Persentase Capaian (%)</label>
                                <input type="number" name="capaian" id="edit-capaian" class="form-control" min="0">
                                <small class="text-muted d-block mt-1" id="edit-capaian-info">Sisa progres maksimal disesuaikan dengan entri ini.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kendala (Jika ada)</label>
                                <input type="text" name="kendala" id="edit-kendala" class="form-control" placeholder="Hambatan saat pelaksanaan">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Foto Dokumentasi</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG, JPEG. Maks 2MB.</small>
                        <div id="edit-foto-preview-container" class="mt-2 d-none">
                            <label class="d-block text-small">Foto Saat Ini:</label>
                            <img src="" id="edit-foto-preview" width="100" class="img-thumbnail">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
        if ($("#table-logbook-dosen").length > 0) {
            $("#table-logbook-dosen").dataTable({
                "columnDefs": [
                    { "sortable": false, "targets": [4, 5, 6] }
                ]
            });
        }

        // Set max date ke hari ini agar date picker tidak bisa pilih masa depan
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        var todayStr = yyyy + '-' + mm + '-' + dd;
        $('#input-tanggal').attr('max', todayStr);

        // Validasi tambahan saat submit form
        $('#modalTambahKegiatan form').on('submit', function(e) {
            var selectedDate = $('#input-tanggal').val();
            if (selectedDate && selectedDate > todayStr) {
                e.preventDefault();
                Swal.fire({
                    title: 'TANGGAL TIDAK VALID!',
                    html: '<b>' + selectedDate.split('-').reverse().join('/') + '</b> melebihi hari ini (<b>' + todayStr.split('-').reverse().join('/') + '</b>).<br>Tanggal pelaksanaan tidak boleh di masa depan.',
                    icon: 'error',
                    confirmButtonText: 'OKE, PERBAIKI',
                    customClass: {
                        popup: 'swal2-neubrutalism'
                    }
                });
                return false;
            }

            var maxCapaian = parseInt('{{ $sisa_capaian }}') || 0;
            var inputCapaian = parseInt($('input[name="capaian"]').val()) || 0;
            if (inputCapaian > maxCapaian) {
                e.preventDefault();
                Swal.fire({
                    title: 'CAPAIAN MELEBIHI BATAS!',
                    html: 'Capaian terinput saat ini sudah mencapai <b>' + (100 - maxCapaian) + '%</b>.<br>Anda hanya dapat mengisi capaian tambahan maksimal <b>' + maxCapaian + '%</b> lagi.',
                    icon: 'warning',
                    confirmButtonText: 'OKE, PERBAIKI',
                    customClass: {
                        popup: 'swal2-neubrutalism'
                    }
                });
                return false;
            }
        });

        // Set max date for edit form too
        $('#edit-tanggal').attr('max', todayStr);

        // Edit button handler
        var currentEditingCapaian = 0;
        $(document).on('click', '.btn-edit-logbook', function() {
            var id = $(this).data('id');
            var tanggal = $(this).data('tanggal');
            var jenis = $(this).data('jenis');
            var uraian = $(this).data('uraian');
            var capaian = parseInt($(this).data('capaian')) || 0;
            var kendala = $(this).data('kendala');
            var foto = $(this).data('foto');
            var url = $(this).data('url');

            currentEditingCapaian = capaian;

            $('#edit-tanggal').val(tanggal);
            $('#edit-jenis').val(jenis);
            $('#edit-uraian').val(uraian);
            $('#edit-capaian').val(capaian);
            $('#edit-kendala').val(kendala);

            // Hitung sisa capaian untuk form edit (sisa_capaian + capaian yang sedang diedit)
            var sisa_capaian = parseInt('{{ $sisa_capaian }}') || 0;
            var maxAllowed = sisa_capaian + capaian;
            $('#edit-capaian').attr('max', maxAllowed).attr('placeholder', '0-' + maxAllowed);
            $('#edit-capaian-info').html('Sisa progres maksimal disesuaikan dengan entri ini: <strong>' + maxAllowed + '%</strong>');

            // Foto preview
            if (foto) {
                $('#edit-foto-preview').attr('src', foto);
                $('#edit-foto-preview-container').removeClass('d-none');
            } else {
                $('#edit-foto-preview-container').addClass('d-none');
            }

            $('#form-edit-logbook').attr('action', url);
            $('#modalEditKegiatan').modal('show');
        });

        // Validasi edit form saat submit
        $('#form-edit-logbook').on('submit', function(e) {
            var selectedDate = $('#edit-tanggal').val();
            if (selectedDate && selectedDate > todayStr) {
                e.preventDefault();
                Swal.fire({
                    title: 'TANGGAL TIDAK VALID!',
                    html: '<b>' + selectedDate.split('-').reverse().join('/') + '</b> melebihi hari ini (<b>' + todayStr.split('-').reverse().join('/') + '</b>).<br>Tanggal pelaksanaan tidak boleh di masa depan.',
                    icon: 'error',
                    confirmButtonText: 'OKE, PERBAIKI',
                    customClass: {
                        popup: 'swal2-neubrutalism'
                    }
                });
                return false;
            }

            var sisa_capaian = parseInt('{{ $sisa_capaian }}') || 0;
            var maxAllowed = sisa_capaian + currentEditingCapaian;
            var inputCapaian = parseInt($('#edit-capaian').val()) || 0;
            if (inputCapaian > maxAllowed) {
                e.preventDefault();
                Swal.fire({
                    title: 'CAPAIAN MELEBIHI BATAS!',
                    html: 'Total progres tidak boleh melebihi 100%.<br>Untuk entri ini, Anda hanya dapat mengisi maksimal <b>' + maxAllowed + '%</b>.',
                    icon: 'warning',
                    confirmButtonText: 'OKE, PERBAIKI',
                    customClass: {
                        popup: 'swal2-neubrutalism'
                    }
                });
                return false;
            }
        });

        // Delete button handler (SweetAlert2)
        $(document).on('click', '.btn-delete-logbook', function() {
            var url = $(this).data('url');
            
            Swal.fire({
                title: 'HAPUS CATATAN?',
                text: 'Apakah Anda yakin ingin menghapus catatan kegiatan ini secara permanen?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'YA, HAPUS',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'swal2-neubrutalism'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = $('<form>', {
                        'action': url,
                        'method': 'POST'
                    }).append($('<input>', {
                        'type': 'hidden',
                        'name': '_token',
                        'value': '{{ csrf_token() }}'
                    })).append($('<input>', {
                        'type': 'hidden',
                        'name': '_method',
                        'value': 'DELETE'
                    }));
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
