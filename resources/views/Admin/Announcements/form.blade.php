@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-{{ isset($announcement) ? 'edit' : 'plus-circle' }} mr-2"></i>{{ isset($announcement) ? 'Edit' : 'Tambah' }} Konten</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item"><a href="{{ route('announcements.index') }}">Kelola Berita & Pengumuman</a></div>
            <div class="breadcrumb-item active">{{ isset($announcement) ? 'Edit' : 'Tambah' }}</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">{{ isset($announcement) ? 'Perbarui Konten' : 'Buat Konten Baru' }}</h2>
        <p class="section-lead">
            {{ isset($announcement) ? 'Ubah informasi berita atau pengumuman yang sudah ada.' : 'Isi form di bawah untuk menerbitkan berita atau pengumuman baru.' }}
        </p>

        <div class="row">
            <div class="col-12 col-lg-8">

                {{-- ALERT ERROR --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert"><span>&times;</span></button>
                            <strong><i class="fas fa-exclamation-triangle mr-1"></i> Terdapat kesalahan:</strong>
                            <ul class="mb-0 mt-2 pl-3">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ isset($announcement) ? route('announcements.update', $announcement->id) : route('announcements.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($announcement)) @method('PUT') @endif

                    {{-- CARD: INFO UTAMA --}}
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-info-circle mr-2 text-primary"></i>Informasi Utama</h4>
                        </div>
                        <div class="card-body">

                            {{-- TIPE --}}
                            <div class="form-group">
                                <label class="font-weight-bold">Jenis Konten <span class="text-danger">*</span></label>
                                <div class="d-flex" style="gap: 1.5rem; flex-wrap: wrap;">
                                    <div class="neu-radio-option" id="opt-pengumuman">
                                        <input type="radio" name="tipe" id="tipe_pengumuman" value="pengumuman"
                                            {{ old('tipe', $announcement->tipe ?? 'pengumuman') == 'pengumuman' ? 'checked' : '' }}
                                            onchange="updateRadioStyle()">
                                        <label for="tipe_pengumuman" class="mb-0">
                                            <i class="fas fa-bullhorn mr-2" style="color: var(--neu-yellow);"></i>
                                            <strong>Pengumuman</strong>
                                            <small class="d-block text-muted" style="font-weight:500; font-size:11px; text-transform:none;">Informasi resmi & penting</small>
                                        </label>
                                    </div>
                                    <div class="neu-radio-option" id="opt-berita">
                                        <input type="radio" name="tipe" id="tipe_berita" value="berita"
                                            {{ old('tipe', $announcement->tipe ?? '') == 'berita' ? 'checked' : '' }}
                                            onchange="updateRadioStyle()">
                                        <label for="tipe_berita" class="mb-0">
                                            <i class="fas fa-newspaper mr-2" style="color: var(--neu-blue);"></i>
                                            <strong>Berita</strong>
                                            <small class="d-block text-muted" style="font-weight:500; font-size:11px; text-transform:none;">Kabar & kegiatan terkini</small>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- JUDUL --}}
                            <div class="form-group">
                                <label class="font-weight-bold" for="judul">
                                    <i class="fas fa-heading mr-1 text-muted"></i> Judul <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="judul" id="judul"
                                       class="form-control @error('judul') is-invalid @enderror"
                                       value="{{ old('judul', $announcement->judul ?? '') }}"
                                       placeholder="Masukkan judul yang menarik..." required>
                                @error('judul')<div class="invalid-feedback"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>

                            {{-- PENULIS --}}
                            <div class="form-group">
                                <label class="font-weight-bold" for="penulis">
                                    <i class="fas fa-user-edit mr-1 text-muted"></i> Penulis / Sumber <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="penulis" id="penulis"
                                       class="form-control @error('penulis') is-invalid @enderror"
                                       value="{{ old('penulis', $announcement->penulis ?? auth()->user()->name) }}"
                                       placeholder="Nama penulis atau sumber..." required>
                                @error('penulis')<div class="invalid-feedback"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>

                            {{-- KONTEN --}}
                            <div class="form-group mb-0">
                                <label class="font-weight-bold" for="konten">
                                    <i class="fas fa-align-left mr-1 text-muted"></i> Konten / Isi <span class="text-danger">*</span>
                                </label>
                                <textarea name="konten" id="konten" rows="10"
                                          class="form-control @error('konten') is-invalid @enderror"
                                          placeholder="Tulis isi konten secara lengkap di sini..." required>{{ old('konten', $announcement->konten ?? '') }}</textarea>
                                @error('konten')<div class="invalid-feedback"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- CARD: MEDIA & PUBLIKASI --}}
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-image mr-2 text-success"></i>Media & Publikasi</h4>
                        </div>
                        <div class="card-body">

                            {{-- GAMBAR --}}
                            <div class="form-group">
                                <label class="font-weight-bold" for="gambar">
                                    <i class="fas fa-photo-video mr-1 text-muted"></i> Gambar Sampul <span class="text-muted small font-weight-normal">(Opsional, maks. 2MB)</span>
                                </label>

                                @if(isset($announcement) && $announcement->gambar)
                                    <div class="mb-3 p-3" style="border: 2px dashed var(--neu-black); border-radius: 10px; background: var(--neu-primary-light);">
                                        <p class="mb-2 small font-weight-bold text-muted"><i class="fas fa-image mr-1"></i> Gambar saat ini:</p>
                                        <img src="{{ asset('uploads/' . $announcement->gambar) }}"
                                             alt="Gambar saat ini"
                                             style="max-height: 180px; border: 2px solid var(--neu-black); border-radius: 8px; box-shadow: 3px 3px 0 var(--neu-black);">
                                        <p class="small text-muted mt-2 mb-0"><i class="fas fa-info-circle mr-1"></i>Upload gambar baru untuk mengganti.</p>
                                    </div>
                                @endif

                                <div class="custom-file">
                                    <input type="file" name="gambar" id="gambar"
                                           class="custom-file-input" accept="image/*"
                                           onchange="previewGambar(this)">
                                    <label class="custom-file-label" for="gambar">Pilih gambar...</label>
                                </div>
                                <div id="gambar-preview" class="mt-3" style="display:none;">
                                    <p class="small font-weight-bold text-success mb-1"><i class="fas fa-check-circle mr-1"></i>Preview gambar baru:</p>
                                    <img id="preview-img" src="#" alt="Preview" style="max-height:180px; border: 2px solid var(--neu-black); border-radius: 8px; box-shadow: 3px 3px 0 var(--neu-black);">
                                </div>
                            </div>
                            
                            {{-- PDF UPLOAD --}}
                            <div class="form-group mt-4 pt-3 border-top">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="sertakan_pdf" name="sertakan_pdf" value="1" {{ (isset($announcement) && $announcement->file_pdf) ? 'checked' : '' }} onchange="togglePdfUpload()">
                                    <label class="custom-control-label font-weight-bold" for="sertakan_pdf" style="cursor: pointer;">
                                        Sertakan Lampiran PDF (Opsional)
                                    </label>
                                </div>
                                
                                <div id="pdf-upload-container" style="display: {{ (isset($announcement) && $announcement->file_pdf) ? 'block' : 'none' }};">
                                    @if(isset($announcement) && $announcement->file_pdf)
                                        <div class="mb-3 p-3 mt-2" style="border: 2px dashed var(--neu-black); border-radius: 10px; background: #fffbf0;">
                                            <p class="mb-2 small font-weight-bold text-muted"><i class="fas fa-file-pdf mr-1"></i> PDF saat ini:</p>
                                            <a href="{{ asset('uploads/' . $announcement->file_pdf) }}" target="_blank" class="btn btn-sm btn-danger font-weight-bold"><i class="fas fa-file-pdf mr-1"></i> Lihat Dokumen PDF</a>
                                            <p class="small text-muted mt-2 mb-0"><i class="fas fa-info-circle mr-1"></i>Upload PDF baru untuk mengganti, atau hilangkan centang untuk menghapus.</p>
                                        </div>
                                    @endif
                                    
                                    <div class="custom-file mt-2">
                                        <input type="file" name="file_pdf" id="file_pdf"
                                               class="custom-file-input" accept="application/pdf">
                                        <label class="custom-file-label" for="file_pdf">Pilih file PDF (Max 5MB)...</label>
                                    </div>
                                </div>
                            </div>
                                @error('gambar')<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>

                            {{-- STATUS AKTIF --}}
                            <div class="form-group mb-0">
                                <div class="p-3" style="border: 2px solid var(--neu-black); border-radius: 10px; background: var(--neu-primary-light);">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="is_active" id="is_active"
                                               {{ old('is_active', $announcement->is_active ?? true) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="is_active">
                                            <i class="fas fa-globe-asia mr-1 text-primary"></i> Tampilkan di Halaman Publik (Aktif)
                                        </label>
                                    </div>
                                    <small class="text-muted ml-4 d-block" style="text-transform:none; font-weight:500;">
                                        Jika dicentang, konten ini akan terlihat oleh pengunjung di landing page.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-{{ isset($announcement) ? 'save' : 'paper-plane' }} mr-2"></i>
                            {{ isset($announcement) ? 'Simpan Perubahan' : 'Terbitkan Sekarang' }}
                        </button>
                        <a href="{{ route('announcements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Batal
                        </a>
                    </div>

                </form>
            </div>

            {{-- SIDEBAR: PANDUAN --}}
            <div class="col-12 col-lg-4">
                <div class="card" style="position: sticky; top: 20px;">
                    <div class="card-header">
                        <h4><i class="fas fa-lightbulb mr-2 text-warning"></i>Panduan Penulisan</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 p-3" style="border: 2px solid var(--neu-yellow); border-radius: 8px; background: #fffbf0;">
                            <p class="font-weight-bold mb-1" style="color: var(--neu-orange);"><i class="fas fa-bullhorn mr-1"></i> Pengumuman</p>
                            <small class="text-muted" style="text-transform:none; font-weight:500; line-height:1.5;">Gunakan untuk informasi resmi seperti jadwal, kebijakan, atau pemberitahuan penting dari LPPM.</small>
                        </div>
                        <div class="mb-3 p-3" style="border: 2px solid var(--neu-blue); border-radius: 8px; background: #f0f5ff;">
                            <p class="font-weight-bold mb-1" style="color: var(--neu-blue);"><i class="fas fa-newspaper mr-1"></i> Berita</p>
                            <small class="text-muted" style="text-transform:none; font-weight:500; line-height:1.5;">Gunakan untuk liputan kegiatan, hasil seminar, kunjungan, atau pencapaian civitas akademika.</small>
                        </div>
                        <hr>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i><small style="text-transform:none; font-weight:600;">Judul singkat, jelas, dan informatif</small></li>
                            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i><small style="text-transform:none; font-weight:600;">Isi konten minimal 3-5 kalimat</small></li>
                            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i><small style="text-transform:none; font-weight:600;">Gambar format JPG/PNG, maks. 2MB</small></li>
                            <li class="mb-0"><i class="fas fa-check text-success mr-2"></i><small style="text-transform:none; font-weight:600;">Centang "Aktif" agar langsung tampil</small></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function updateRadioStyle() {
        const opts = ['pengumuman', 'berita'];
        opts.forEach(val => {
            const opt = document.getElementById('opt-' + val);
            const radio = document.getElementById('tipe_' + val);
            if (radio && opt) {
                if (radio.checked) {
                    opt.style.borderColor = 'var(--neu-primary)';
                    opt.style.background = 'var(--neu-primary-light)';
                    opt.style.boxShadow = '4px 4px 0 var(--neu-primary)';
                } else {
                    opt.style.borderColor = 'var(--neu-black)';
                    opt.style.background = '#fff';
                    opt.style.boxShadow = '3px 3px 0 var(--neu-black)';
                }
            }
        });
    }

    function previewGambar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('gambar-preview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
            // Update custom-file-label
            const fileName = input.files[0].name;
            input.nextElementSibling.textContent = fileName;
        }
    }

    function togglePdfUpload() {
        const checkbox = document.getElementById('sertakan_pdf');
        const container = document.getElementById('pdf-upload-container');
        if (checkbox.checked) {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }

    // Init on load
    document.addEventListener('DOMContentLoaded', function() {
        updateRadioStyle();

        // custom-file-input label update
        document.querySelectorAll('.custom-file-input').forEach(input => {
            input.addEventListener('change', function() {
                if (this.id !== 'gambar') {
                    const fileName = this.files[0] ? this.files[0].name : 'Pilih file...';
                    this.nextElementSibling.textContent = fileName;
                }
            });
        });
    });
</script>

<style>
    .neu-radio-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border: 2px solid var(--neu-black);
        border-radius: 10px;
        background: #fff;
        box-shadow: 3px 3px 0 var(--neu-black);
        cursor: pointer;
        transition: all 0.2s ease;
        min-width: 170px;
    }
    .neu-radio-option:hover {
        transform: translate(-2px, -2px);
        box-shadow: 5px 5px 0 var(--neu-black);
    }
    .neu-radio-option input[type="radio"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .neu-radio-option label {
        cursor: pointer;
        line-height: 1.3;
    }
    .form-control {
        border: 2px solid var(--neu-black) !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 15px !important;
        box-shadow: 3px 3px 0 var(--neu-black) !important;
        transition: all 0.2s ease !important;
    }
    .form-control:focus {
        border-color: var(--neu-primary) !important;
        box-shadow: 4px 4px 0 var(--neu-primary) !important;
        outline: none !important;
    }
    .form-control.is-invalid {
        border-color: var(--neu-red) !important;
        box-shadow: 3px 3px 0 var(--neu-red) !important;
    }
    .custom-file-label {
        border: 2px solid var(--neu-black) !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 14px !important;
        box-shadow: 3px 3px 0 var(--neu-black) !important;
        height: calc(2.25rem + 8px) !important;
        line-height: 2.25 !important;
    }
    .custom-file-label::after {
        background-color: var(--neu-primary) !important;
        color: #fff !important;
        font-weight: 700 !important;
        border-left: 2px solid var(--neu-black) !important;
        border-radius: 0 6px 6px 0 !important;
        height: 100% !important;
        content: "Browse" !important;
    }
    .custom-file-input {
        height: calc(2.25rem + 8px) !important;
    }
    .form-group label {
        font-size: 14px !important;
        letter-spacing: 0.3px;
        margin-bottom: 8px !important;
    }
    textarea.form-control {
        min-height: 220px;
        resize: vertical;
    }
</style>
@endpush
