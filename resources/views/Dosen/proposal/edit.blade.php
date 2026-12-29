@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/select2/dist/css/select2.min.css') }}">
@endpush

@section('content')
    <style>
        .required-star {
            color: red;
            margin-left: 3px;
        }
        .select2-container {
            width: 100% !important;
        }
    </style>

    <section class="section">
        <div class="section-header">
            <h1>Perbaiki & Edit Proposal</h1>
        </div>

        <div class="section-body">
            {{-- Alert Catatan LPPM --}}
            @if($proposal->catatan)
                <div class="alert alert-warning shadow-sm border-dark neu-card p-4 mb-4" style="border-width: 3px !important;">
                    <div class="alert-title font-weight-bold text-dark"><i class="fas fa-exclamation-triangle mr-2"></i> Catatan Revisi LPPM:</div>
                    <span class="text-dark">{{ $proposal->catatan }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert"><span>&times;</span></button>
                        <strong>Terjadi Kesalahan!</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('proposal.update', $proposal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- I. Identitas Ketua Tim --}}
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>I. Identitas Ketua Tim</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap (Ketua)</label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>NUPTK</label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->nidn }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- II. Detail Kegiatan --}}
                <div class="card card-primary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>II. Detail Kegiatan</h4>
                        <div id="wrapper_download_template">
                            <a href="{{ asset('template/template_f1_penelitian.docx') }}" id="btn_download_template" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-file-word"></i> Unduh Template <span id="text_jenis_template">Penelitian (F1)</span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Jenis Usulan<span class="required-star">*</span></label>
                                    <select name="jenis" id="pilih_jenis" class="form-control" required>
                                        <option value="penelitian" data-url="{{ asset('template/template_f1_penelitian.docx') }}" data-label="Penelitian (F1)" {{ old('jenis', $proposal->jenis) == 'penelitian' ? 'selected' : '' }}>Penelitian (F1)</option>
                                        <option value="pengabdian" data-url="{{ asset('template/template_f2_pengabdian.docx') }}" data-label="Pengabdian Masyarakat (F2)" {{ old('jenis', $proposal->jenis) == 'pengabdian' ? 'selected' : '' }}>Pengabdian Masyarakat (F2)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tahun Akademik<span class="required-star">*</span></label>
                                    <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2026" value="{{ old('tahun', $proposal->tahun) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Jangka Waktu (Bulan)<span class="required-star">*</span></label>
                                    <input type="number" name="jangka_waktu" class="form-control" placeholder="Contoh: 6" value="{{ old('jangka_waktu', $proposal->jangka_waktu) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Judul Kegiatan<span class="required-star">*</span></label>
                            <textarea name="judul" class="form-control" rows="3" required placeholder="Masukkan judul penelitian/pengabdian">{{ old('judul', $proposal->judul) }}</textarea>
                        </div>

                        {{-- NO KERJASAMA & LAMPIRAN MOU --}}
                        @php $hasKerjasama = old('has_kerjasama', $proposal->no_kerjasama ? '1' : ''); @endphp
                        <div class="form-group">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="chk_kerjasama" name="has_kerjasama" value="1" {{ $hasKerjasama ? 'checked' : '' }} onchange="toggleKerjasama(this)">
                                <label class="custom-control-label font-weight-bold" for="chk_kerjasama">
                                    <i class="fas fa-handshake mr-1 text-info"></i> Ada No. Kerjasama / MOU
                                </label>
                            </div>
                            <div id="wrapper_kerjasama" style="display: {{ $hasKerjasama ? 'block' : 'none' }};">
                                <div class="card border-info" style="border-left: 4px solid #17a2b8 !important;">
                                    <div class="card-body py-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold text-info"><i class="fas fa-file-contract mr-1"></i> No. Kerjasama</label>
                                                    <input type="text" name="no_kerjasama" class="form-control" placeholder="Contoh: PKS/001/AMIK/2026" value="{{ old('no_kerjasama', $proposal->no_kerjasama) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold text-info"><i class="fas fa-paperclip mr-1"></i> Lampiran MOU <small class="text-muted">(Jika Ada)</small></label>
                                                    @if ($proposal->file_mou)
                                                        <div class="mb-2">
                                                            <a href="{{ route('berkas.lihat', $proposal->file_mou) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                                <i class="fas fa-file-alt mr-1"></i> Lihat MOU Saat Ini
                                                            </a>
                                                            <small class="text-muted d-block mt-1">Upload file baru untuk mengganti.</small>
                                                        </div>
                                                    @endif
                                                    <input type="file" name="file_mou" class="form-control-file" accept=".pdf,.doc,.docx">
                                                    <small class="form-text text-muted">Format: PDF / DOC / DOCX. Maks. 5MB.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- INPUT LINK GDRIVE --}}
                        <div class="form-group">
                            <label class="font-weight-bold text-danger">Link Google Drive<span class="required-star">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text text-primary">
                                        <i class="fab fa-google-drive"></i>
                                    </div>
                                </div>
                                <input type="url" name="gdrive_link" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('gdrive_link', $proposal->gdrive_link) }}" required>
                            </div>
                            <small class="form-text text-muted">
                                * Pastikan pengaturan akses di Google Drive adalah <strong>"Siapa saja yang memiliki link"</strong> (Anyone with the link).
                            </small>
                        </div>
                    </div>
                </div>

                {{-- III. Sumber Dana --}}
                <div class="card card-info">
                    <div class="card-header">
                        <h4>III. Sumber Dana Usulan</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label d-block font-weight-bold">Pilih Sumber Dana:</label>
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" class="custom-control-input dana-check" id="check_mandiri" data-target="#input_mandiri" {{ $proposal->dana_mandiri > 0 ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="check_mandiri">Dana Mandiri</label>
                                </div>
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" class="custom-control-input dana-check" id="check_hibah" data-target="#section_hibah_dinamis" {{ $proposal->dana_hibah > 0 ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="check_hibah">Hibah Luar</label>
                                </div>
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" class="custom-control-input dana-check" id="check_pt" data-target="#input_pt" {{ $proposal->dana_pt > 0 ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="check_pt">Dana Perguruan Tinggi</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nominal Mandiri (Rp)</label>
                                    <input type="number" name="dana_mandiri" id="input_mandiri" class="form-control dana-input {{ $proposal->dana_mandiri > 0 ? '' : 'bg-light' }}" value="{{ old('dana_mandiri', $proposal->dana_mandiri) }}" {{ $proposal->dana_mandiri > 0 ? '' : 'readonly' }}>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Nominal Hibah</label>
                                    <input type="number" name="dana_hibah" id="input_hibah" class="form-control dana-input bg-light font-weight-bold" value="{{ old('dana_hibah', $proposal->dana_hibah) }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nominal Dana PT (Rp)</label>
                                    <input type="number" name="dana_pt" id="input_pt" class="form-control dana-input {{ $proposal->dana_pt > 0 ? '' : 'bg-light' }}" value="{{ old('dana_pt', $proposal->dana_pt) }}" {{ $proposal->dana_pt > 0 ? '' : 'readonly' }}>
                                </div>
                            </div>

                            <div class="col-md-12 {{ $proposal->dana_hibah > 0 ? '' : 'd-none' }}" id="section_hibah_dinamis">
                                <div class="p-3 border rounded mb-3 bg-whitesmoke">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0 text-dark">Rincian Hibah Luar</h6>
                                        <button type="button" class="btn btn-info btn-sm" id="btn_tambah_hibah">
                                            <i class="fas fa-plus"></i> Tambah Asal Hibah
                                        </button>
                                    </div>
                                    <div id="container_hibah">
                                        @if($proposal->detail_hibah && count($proposal->detail_hibah) > 0)
                                            @foreach($proposal->detail_hibah as $hIndex => $h)
                                                <div class="row mb-2 hibah-row">
                                                    <div class="col-md-7">
                                                        <input type="text" name="asal_hibah[]" class="form-control" placeholder="Asal Hibah (Contoh: BRIN)" value="{{ $h['asal'] }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="number" name="nominal_hibah[]" class="form-control nominal-hibah-item" placeholder="Nominal Rp" value="{{ $h['nominal'] }}">
                                                    </div>
                                                    <div class="col-md-1">
                                                        @if($hIndex > 0)
                                                            <button type="button" class="btn btn-danger remove-hibah"><i class="fas fa-trash-alt"></i></button>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="row mb-2 hibah-row">
                                                <div class="col-md-7">
                                                    <input type="text" name="asal_hibah[]" class="form-control" placeholder="Asal Hibah (Contoh: BRIN)">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="number" name="nominal_hibah[]" class="form-control nominal-hibah-item" placeholder="Nominal Rp" value="0">
                                                </div>
                                                <div class="col-md-1"></div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Total Keseluruhan Dana Usulan</label>
                                    <input type="text" id="total_dana_display" class="form-control form-control-lg bg-light font-weight-bold" value="Rp 0" readonly>
                                    <input type="hidden" name="dana_usulan" id="dana_usulan_hidden" value="{{ old('dana_usulan', $proposal->dana_usulan) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- IV. Anggota Tim --}}
                <div class="card card-primary">
                    <div class="card-header d-flex justify-content-between">
                        <h4>IV. Anggota Tim Peneliti/Pengabdian</h4>
                        <button type="button" class="btn btn-success btn-sm" id="btn_tambah_anggota">
                            <i class="fas fa-user-plus"></i> Tambah Anggota
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="container_anggota" class="row">
                            @if($proposal->detail_anggota && count($proposal->detail_anggota) > 0)
                                @foreach($proposal->detail_anggota as $index => $item)
                                    @php
                                        // Cari apakah anggota ini mahasiswa atau dosen
                                        $isMhs = false;
                                        if (isset($item['nidn'])) {
                                            $person = \App\Models\User::where('nidn', $item['nidn'])->first();
                                            if ($person && $person->role == 'mahasiswa') {
                                                $isMhs = true;
                                            }
                                        }
                                    @endphp
                                    <div class="col-md-6 anggota-item mb-4">
                                        <div class="p-4 border rounded shadow-sm bg-light position-relative">
                                            @if($index > 0)
                                                <button type="button" class="btn btn-danger btn-sm neu-btn-sm position-absolute remove-anggota" style="top:15px; right:15px; z-index: 10;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="text-primary mb-0 font-weight-bold">{{ $index == 0 ? 'Anggota 1' : 'Anggota Tambahan' }}</h6>
                                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                    <label class="btn btn-outline-primary btn-sm {{ !$isMhs ? 'active' : '' }}">
                                                        <input type="radio" class="switch-role" name="role_toggle[{{ $index }}]" value="dosen" {{ !$isMhs ? 'checked' : '' }}> Dosen
                                                    </label>
                                                    <label class="btn btn-outline-primary btn-sm {{ $isMhs ? 'active' : '' }}">
                                                        <input type="radio" class="switch-role" name="role_toggle[{{ $index }}]" value="mahasiswa" {{ $isMhs ? 'checked' : '' }}> Mhs
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="label-pilih">{{ $isMhs ? 'Pilih Mahasiswa' : 'Pilih Dosen' }}<span class="required-star">*</span></label>
                                                <select class="form-control select-personil select2" required>
                                                    <option value="">-- Pilih --</option>
                                                    @if($isMhs)
                                                        @foreach ($mahasiswas as $m)
                                                            <option value="{{ $m->id }}" data-nidn="{{ $m->nim ?? $m->nidn }}" data-prodi="{{ $m->prodi }}" data-type="mahasiswa" {{ $item['nama'] == $m->name ? 'selected' : '' }}>
                                                                {{ $m->name }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        @foreach ($dosens as $dosen)
                                                            <option value="{{ $dosen->id }}" data-nidn="{{ $dosen->nidn }}" data-prodi="{{ $dosen->prodi }}" data-type="dosen" {{ $item['nama'] == $dosen->name ? 'selected' : '' }}>
                                                                {{ $dosen->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <hr>
                                            <div class="form-group">
                                                <label>Nama Lengkap<span class="required-star">*</span></label>
                                                <input type="text" name="detail_anggota[{{ $index }}][nama]" class="form-control input-nama" value="{{ $item['nama'] }}" required readonly>
                                            </div>
                                            <div class="form-group">
                                                <label class="label-identitas">{{ $isMhs ? 'NIM' : 'NUPTK' }}<span class="required-star">*</span></label>
                                                <input type="text" name="detail_anggota[{{ $index }}][nidn]" class="form-control input-nidn" value="{{ $item['nidn'] }}" required readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Program Studi<span class="required-star">*</span></label>
                                                <input type="text" name="detail_anggota[{{ $index }}][prodi]" class="form-control input-prodi" value="{{ $item['prodi'] }}" required>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-md-6 anggota-item mb-4">
                                    <div class="p-4 border rounded shadow-sm bg-light position-relative">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="text-primary mb-0 font-weight-bold">Anggota 1</h6>
                                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                <label class="btn btn-outline-primary btn-sm active">
                                                    <input type="radio" class="switch-role" name="role_toggle[0]" value="dosen" checked> Dosen
                                                </label>
                                                <label class="btn btn-outline-primary btn-sm">
                                                    <input type="radio" class="switch-role" name="role_toggle[0]" value="mahasiswa"> Mhs
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="label-pilih">Pilih Dosen<span class="required-star">*</span></label>
                                            <select class="form-control select-personil select2" required>
                                                <option value="">-- Pilih --</option>
                                                @foreach ($dosens as $dosen)
                                                    <option value="{{ $dosen->id }}" data-nidn="{{ $dosen->nidn }}" data-prodi="{{ $dosen->prodi }}" data-type="dosen">
                                                        {{ $dosen->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <hr>
                                        <div class="form-group">
                                            <label>Nama Lengkap<span class="required-star">*</span></label>
                                            <input type="text" name="detail_anggota[0][nama]" class="form-control input-nama" required readonly>
                                        </div>
                                        <div class="form-group">
                                            <label class="label-identitas">NUPTK<span class="required-star">*</span></label>
                                            <input type="text" name="detail_anggota[0][nidn]" class="form-control input-nidn" required readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Program Studi<span class="required-star">*</span></label>
                                            <input type="text" name="detail_anggota[0][prodi]" class="form-control input-prodi" required>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer text-right bg-whitesmoke">
                        <a href="{{ route('proposal.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-primary btn-lg px-5">Simpan Perubahan & Kirim</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- Data Source untuk JQuery --}}
    <div id="data_dosen_source" class="d-none">
        @foreach($dosens as $d)
            <option value="{{ $d->id }}" data-nidn="{{ $d->nidn }}" data-prodi="{{ $d->prodi }}" data-type="dosen">{{ $d->name }} (NUPTK: {{ $d->nidn }})</option>
        @endforeach
    </div>
    <div id="data_mhs_source" class="d-none">
        @foreach($mahasiswas as $m)
            <option value="{{ $m->id }}" data-nidn="{{ $m->nim ?? $m->nidn }}" data-prodi="{{ $m->prodi }}" data-type="mahasiswa">{{ $m->name }} (NIM: {{ $m->nim ?? $m->nidn }})</option>
        @endforeach
    </div>

    @push('scripts')
    <script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi Select2
            $('.select-personil').select2();

            // --- DOWNLOAD TEMPLATE LOGIC ---
            $('#pilih_jenis').on('change', function() {
                let selected = $(this).find(':selected');
                let url = selected.data('url');
                let label = selected.data('label');
                $('#btn_download_template').attr('href', url);
                $('#text_jenis_template').text(label);
            });

            // --- DANA CALCULATION ---
            function hitungTotal() {
                let total = 0;
                $('.dana-input').each(function() {
                    total += parseInt($(this).val()) || 0;
                });
                $('#total_dana_display').val('Rp ' + total.toLocaleString('id-ID'));
                $('#dana_usulan_hidden').val(total);
            }

            function hitungHibahLuar() {
                let totalHibah = 0;
                $('.nominal-hibah-item').each(function() {
                    totalHibah += parseInt($(this).val()) || 0;
                });
                $('#input_hibah').val(totalHibah);
                hitungTotal();
            }

            $('.dana-check').on('change', function() {
                let target = $(this).data('target');
                if ($(this).is(':checked')) {
                    if(target === '#section_hibah_dinamis') $(target).removeClass('d-none');
                    else $(target).prop('readonly', false).removeClass('bg-light');
                } else {
                    if(target === '#section_hibah_dinamis') {
                        $(target).addClass('d-none');
                        $('.nominal-hibah-item').val(0);
                        hitungHibahLuar();
                    } else {
                        $(target).prop('readonly', true).addClass('bg-light').val(0);
                    }
                    hitungTotal();
                }
            });

            $('#input_mandiri, #input_pt').on('input', hitungTotal);
            $(document).on('input', '.nominal-hibah-item', hitungHibahLuar);

            $('#btn_tambah_hibah').click(function() {
                $('#container_hibah').append(`
                    <div class="row mb-2 hibah-row">
                        <div class="col-md-7"><input type="text" name="asal_hibah[]" class="form-control" placeholder="Asal Hibah"></div>
                        <div class="col-md-4"><input type="number" name="nominal_hibah[]" class="form-control nominal-hibah-item" value="0"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-danger remove-hibah"><i class="fas fa-trash-alt"></i></button></div>
                    </div>`);
            });

            $(document).on('click', '.remove-hibah', function() {
                $(this).closest('.hibah-row').remove();
                hitungHibahLuar();
            });

            // --- DYNAMIC MEMBERS LOGIC ---
            let anggotaCount = {{ $proposal->detail_anggota ? count($proposal->detail_anggota) : 1 }};
            $('#btn_tambah_anggota').click(function(e) {
                e.preventDefault();
                let html = `
                <div class="col-md-6 anggota-item mb-4">
                    <div class="p-4 border rounded shadow-sm bg-light position-relative">
                        <button type="button" class="btn btn-danger btn-sm neu-btn-sm position-absolute remove-anggota" style="top:15px; right:15px; z-index: 10;">
                            <i class="fas fa-times"></i>
                        </button>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="text-primary mb-0 font-weight-bold">Anggota Tambahan</h6>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                <label class="btn btn-outline-primary btn-sm active">
                                    <input type="radio" class="switch-role" name="role_toggle[${anggotaCount}]" value="dosen" checked> Dosen
                                </label>
                                <label class="btn btn-outline-primary btn-sm">
                                    <input type="radio" class="switch-role" name="role_toggle[${anggotaCount}]" value="mahasiswa"> Mhs
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-pilih">Pilih Dosen<span class="required-star">*</span></label>
                            <select class="form-control select-personil" required>
                                <option value="">-- Pilih --</option>
                                ${$('#data_dosen_source').html()}
                            </select>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Nama Lengkap<span class="required-star">*</span></label>
                            <input type="text" name="detail_anggota[${anggotaCount}][nama]" class="form-control input-nama" required readonly>
                        </div>
                        <div class="form-group">
                            <label class="label-identitas">NUPTK<span class="required-star">*</span></label>
                            <input type="text" name="detail_anggota[${anggotaCount}][nidn]" class="form-control input-nidn" required readonly>
                        </div>
                        <div class="form-group">
                            <label>Program Studi<span class="required-star">*</span></label>
                            <input type="text" name="detail_anggota[${anggotaCount}][prodi]" class="form-control input-prodi" required>
                        </div>
                    </div>
                </div>`;
                $('#container_anggota').append(html);
                $(`#container_anggota .anggota-item:last-child .select-personil`).select2();
                anggotaCount++;
            });

            $(document).on('change', '.switch-role', function() {
                let card = $(this).closest('.anggota-item');
                let role = $(this).val();
                let select = card.find('.select-personil');
                card.find('.input-nama, .input-nidn, .input-prodi').val('');
                if(role === 'mahasiswa') {
                    card.find('.label-pilih').html('Pilih Mahasiswa<span class="required-star">*</span>');
                    card.find('.label-identitas').html('NIM<span class="required-star">*</span>');
                    select.html('<option value="">-- Pilih Mahasiswa --</option>' + $('#data_mhs_source').html());
                } else {
                    card.find('.label-pilih').html('Pilih Dosen<span class="required-star">*</span>');
                    card.find('.label-identitas').html('NUPTK<span class="required-star">*</span>');
                    select.html('<option value="">-- Pilih Dosen --</option>' + $('#data_dosen_source').html());
                }
                
                select.trigger('change.select2');
            });

            $(document).on('change', '.select-personil', function() {
                let card = $(this).closest('.anggota-item');
                let selected = $(this).find(':selected');
                if (selected.val() !== "") {
                    card.find('.input-nama').val(selected.text().trim());
                    card.find('.input-nidn').val(selected.data('nidn'));
                    card.find('.input-prodi').val(selected.data('prodi'));
                }
            });

            $(document).on('click', '.remove-anggota', function() {
                $(this).closest('.anggota-item').remove();
            });

            // Init
            $('#pilih_jenis').trigger('change');
            hitungTotal();
        });

        function toggleKerjasama(checkbox) {
            if (checkbox.checked) {
                document.getElementById('wrapper_kerjasama').style.display = 'block';
            } else {
                document.getElementById('wrapper_kerjasama').style.display = 'none';
            }
        }
    </script>
    @endpush
@endsection
