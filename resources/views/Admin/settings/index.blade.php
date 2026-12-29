@extends('layouts.app')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Custom Select2 Neubrutalism */
        .select2-container--default .select2-selection--single {
            border: 2px solid var(--neu-black);
            border-radius: 4px;
            height: calc(2.25rem + 2px);
            font-weight: bold;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: calc(2.25rem);
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(2.25rem);
        }
    </style>
@endpush

@section('content')
<section class="section">
    <div class="section-header neu-card border-0 mb-4" style="background: var(--neu-primary); color: var(--neu-white); border-radius: 12px; padding: 25px;">
        <h1 class="mb-0" style="color: var(--neu-white); font-weight: 800; font-size: 28px;">
            <i class="fas fa-cogs mr-2" style="color: var(--neu-yellow);"></i> Pengaturan Penyimpanan Server
        </h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ url('/dashboard') }}" style="color: var(--neu-yellow); font-weight: bold;">Dashboard</a></div>
            <div class="breadcrumb-item" style="color: var(--neu-white);">Pengaturan</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible show fade" style="border: 2px solid var(--neu-black); font-weight: bold;">
            <div class="alert-body">
                <button class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-12 col-md-8">
            <div class="card neu-card mb-4">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    <div class="card-header bg-white" style="border-bottom: 3px solid var(--neu-black);">
                        <h4 style="color: var(--neu-black); font-weight: 800; font-size: 20px;">Konfigurasi API Google Drive</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning" style="border: 2px solid var(--neu-black); border-radius: 8px;">
                            <strong>Penting!</strong> Jika Anda memilih opsi "Google Drive", sistem secara otomatis akan membuat folder dan mengunggah gambar/berita melalui API Google.
                        </div>
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Mode Penyimpanan Utama</label>
                            <select name="active_storage" class="form-control" style="border: 2px solid var(--neu-black); font-weight: bold;">
                                <option value="local" {{ ($settings['active_storage'] ?? 'local') == 'local' ? 'selected' : '' }}>Penyimpanan Lokal (Hosting)</option>
                                <option value="gdrive" {{ ($settings['active_storage'] ?? 'local') == 'gdrive' ? 'selected' : '' }}>Google Drive API (Cloud)</option>
                            </select>
                        </div>
                        
                        <hr style="border-top: 2px dashed var(--neu-black); margin: 30px 0;">
                        
                        <h5 class="mb-3 font-weight-bold">1. Kredensial Akun Google Cloud Editor</h5>
                        <p class="text-muted">Gunakan satu akun Google Cloud utama sebagai perantara (*Editor*) untuk mengakses dan membuat folder secara otomatis.</p>
                        
                        <div class="form-group">
                            <label>Google Drive Client ID</label>
                            <input type="text" name="gdrive_client_id" class="form-control" value="{{ $settings['gdrive_client_id'] ?? '' }}" placeholder="Contoh: 123456789-xxxx.apps.googleusercontent.com" style="border: 2px solid var(--neu-black);">
                        </div>
                        <div class="form-group">
                            <label>Google Drive Client Secret</label>
                            <input type="password" name="gdrive_client_secret" class="form-control" value="{{ $settings['gdrive_client_secret'] ?? '' }}" placeholder="Contoh: GOCSPX-xxxx" style="border: 2px solid var(--neu-black);">
                        </div>
                        <div class="form-group">
                            <label>Google Drive Refresh Token</label>
                            <input type="password" name="gdrive_refresh_token" class="form-control" value="{{ $settings['gdrive_refresh_token'] ?? '' }}" placeholder="Contoh: 1//04xxxxx..." style="border: 2px solid var(--neu-black);">
                            <small class="text-muted d-block mt-2" style="font-weight: bold; line-height: 1.5;">
                                <i class="fas fa-info-circle text-info"></i> <strong>Fungsi:</strong> Token ini bertindak sebagai "kunci akses permanen" yang membuat sistem kita tidak perlu meminta persetujuan login Google berulang kali setiap akan membuat folder atau mengunggah file.<br>
                                <strong>Contoh Input:</strong> Teks acak yang sangat panjang dan biasanya selalu diawali dengan format <code>1//...</code> (Contoh: <code>1//04xyzABCdef123GHIjkl...</code>).
                            </small>
                        </div>
                        
                        <hr style="border-top: 2px dashed var(--neu-black); margin: 30px 0;">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 font-weight-bold">2. Target Folder Google Drive Aktif</h5>
                            <button type="button" class="btn btn-warning btn-sm font-weight-bold" data-toggle="modal" data-target="#modalTambahFolder" style="border: 2px solid var(--neu-black);">
                                <i class="fas fa-plus"></i> Tambah Link Folder
                            </button>
                        </div>
                        <p class="text-muted">Pilih Folder G-Drive mana yang ingin dijadikan tempat penyimpanan utama saat ini (misal: GDrive 2026 atau GDrive 2027). Pastikan akun Editor di atas telah diberikan akses "Editor" ke folder ini.</p>
                        
                        <div class="form-group">
                            <label>Pilih Folder Penyimpanan</label>
                            <div class="d-flex" style="gap: 10px;">
                                <div style="flex-grow: 1;">
                                    <select name="gdrive_folder_id" id="select_gdrive_folder" class="form-control select2" style="width: 100%;">
                                        <option value="">-- Pilih Folder Tersimpan --</option>
                                        @foreach($gdrive_folders as $folder)
                                            <option value="{{ $folder['id'] }}" {{ ($settings['gdrive_folder_id'] ?? '') == $folder['id'] ? 'selected' : '' }}>
                                                {{ $folder['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer bg-light text-right" style="border-top: 3px solid var(--neu-black);">
                        <button type="submit" class="btn btn-primary font-weight-bold" style="border: 2px solid var(--neu-black);">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card neu-card">
                <div class="card-header bg-dark text-white" style="border-bottom: 3px solid var(--neu-black);">
                    <h4 style="font-weight: 800; font-size: 16px;"><i class="fas fa-folder-open"></i> Daftar Folder Tersimpan</h4>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($gdrive_folders as $folder)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-dark">{{ $folder['name'] }}</strong><br>
                                    <small class="text-muted text-monospace" style="font-size: 10px;">ID: {{ $folder['folder_id'] }}</small>
                                </div>
                                <form action="{{ route('settings.deleteFolder', $folder['id']) }}" method="POST" onsubmit="return confirm('Hapus folder ini dari daftar?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="border: 2px solid var(--neu-black);">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">Belum ada folder yang ditambahkan.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="card neu-card mt-4">
                <div class="card-header bg-info text-white" style="border-bottom: 3px solid var(--neu-black);">
                    <h4 style="font-weight: 800; font-size: 16px;"><i class="fas fa-question-circle"></i> Panduan G-Cloud</h4>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-outline-info btn-block font-weight-bold" data-toggle="modal" data-target="#modalPanduan">
                        Cara Mendapatkan API Key
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Modal Tambah Folder --}}
<div class="modal fade" id="modalTambahFolder" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content neu-card">
            <form action="{{ route('settings.addFolder') }}" method="POST" id="formTambahFolder">
                @csrf
                <div class="modal-header bg-warning" style="border-bottom: 3px solid var(--neu-black);">
                    <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-plus"></i> Tambah Folder Target</h5>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Identitas Folder</label>
                        <input type="text" name="folder_name" class="form-control" placeholder="Contoh: Arsip Penelitian LPPM 2026" required style="border: 2px solid var(--neu-black);">
                    </div>
                    <div class="form-group">
                        <label>Tautan / Link Google Drive</label>
                        <input type="text" id="input_folder_link" class="form-control" placeholder="Tempelkan link folder G-Drive di sini..." style="border: 2px solid var(--neu-black);">
                        <small class="text-muted mt-2 d-block">Atau Anda bisa langsung memasukkan ID Foldernya di bawah.</small>
                    </div>
                    <div class="form-group">
                        <label>ID Folder (Otomatis / Manual)</label>
                        <input type="text" id="input_folder_id" name="folder_id" class="form-control bg-light" placeholder="ID otomatis terisi..." required style="border: 2px solid var(--neu-black); font-family: monospace;">
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-top: 3px solid var(--neu-black);">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-weight-bold" style="border: 2px solid var(--neu-black);">Simpan Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Panduan --}}
<div class="modal fade" id="modalPanduan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content neu-card">
            <div class="modal-header bg-info" style="border-bottom: 3px solid var(--neu-black);">
                <h5 class="modal-title font-weight-bold text-white"><i class="fas fa-book"></i> Panduan Konfigurasi Google Cloud API</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <h6>Langkah 1: Mengaktifkan Google Drive API</h6>
                <ol>
                    <li>Buka <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a>, masuk menggunakan akun Google Anda (pastikan ini akun utama yang aman).</li>
                    <li>Buat Project baru (misal: "LPPM Storage").</li>
                    <li>Cari <strong>Google Drive API</strong> di kotak pencarian bagian atas, pilih, lalu klik tombol <strong>Enable</strong> (Aktifkan).</li>
                </ol>

                <h6 class="mt-4">Langkah 2: Konfigurasi Layar Persetujuan (OAuth Consent Screen)</h6>
                <ol>
                    <li>Pergi ke menu <strong>APIs & Services</strong> > <strong>OAuth consent screen</strong> di panel sebelah kiri.</li>
                    <li>Pilih <strong>External</strong> dan klik <strong>Create</strong>.</li>
                    <li>Isi kolom <em>App name</em> dan <em>User support email</em>. Scroll ke paling bawah dan isi juga <em>Developer contact information</em>. Klik <strong>Save and Continue</strong>.</li>
                    <li>Lewati bagian <em>Scopes</em> (klik Save and Continue).</li>
                    <li>Di bagian <strong>Test users</strong>, klik <strong>+ Add Users</strong>, lalu masukkan <strong>Alamat Email Google Anda sendiri</strong> (email yang sedang digunakan). Klik Add, lalu Save and Continue.</li>
                    <li>Terakhir, kembali ke Dasbor (Back to Dashboard). Status harusnya <em>Testing</em>.</li>
                </ol>

                <h6 class="mt-4">Langkah 3: Membuat Kredensial (Client ID & Secret)</h6>
                <ol>
                    <li>Beralih ke menu <strong>Credentials</strong> di panel kiri.</li>
                    <li>Klik <strong>+ Create Credentials</strong> (di bagian atas layar) > Pilih <strong>OAuth client ID</strong>.</li>
                    <li>Pilih Application Type: <strong>Web application</strong>.</li>
                    <li>Beri nama bebas (misal: "LPPM Web Client").</li>
                    <li>Scroll ke bagian <strong>Authorized redirect URIs</strong>, klik <strong>+ Add URI</strong>, lalu masukkan alamat ini persis tanpa spasi: <code>https://developers.google.com/oauthplayground</code> (Ini wajib untuk langkah 4).</li>
                    <li>Klik <strong>Create</strong>. Sebuah pop-up akan muncul menampilkan <strong>Client ID</strong> dan <strong>Client Secret</strong> Anda. Salin kedua kode tersebut ke pengaturan LPPM.</li>
                </ol>

                <h6 class="mt-4">Langkah 4: Mendapatkan Refresh Token (Kunci Permanen)</h6>
                <ol>
                    <li>Buka tab baru dan kunjungi <a href="https://developers.google.com/oauthplayground/" target="_blank">Google OAuth 2.0 Playground</a>.</li>
                    <li>Klik ikon <strong>Roda Gigi (Settings)</strong> di pojok kanan atas. Centang kotak <strong>"Use your own OAuth credentials"</strong>.</li>
                    <li>Masukkan <strong>Client ID</strong> dan <strong>Client Secret</strong> yang baru saja Anda salin ke dalam kotak OAuth Client ID dan OAuth Client secret, lalu klik <strong>Close</strong>.</li>
                    <li>Di bilah kiri layar (Step 1), cari baris <strong>Drive API v3</strong>, klik untuk membuka dropdown, lalu pilih yang paling atas yaitu: <code>https://www.googleapis.com/auth/drive</code>.</li>
                    <li>Klik tombol biru <strong>Authorize APIs</strong>.</li>
                    <li>Anda akan diarahkan ke halaman login. <strong>Pilih akun Google Anda</strong> (harus sama dengan email yang didaftarkan di <em>Test users</em> pada Langkah 2).</li>
                    <li>Jika muncul peringatan <em>"Google hasn't verified this app"</em>, klik <strong>Continue</strong>. Lalu pada layar permintaan akses, klik <strong>Allow / Lanjutkan</strong>.</li>
                    <li>Anda akan dikembalikan ke halaman Playground (masuk ke Step 2). Klik tombol biru bertuliskan <strong>Exchange authorization code for tokens</strong>.</li>
                    <li>Tunggu sebentar. Di layar bagian bawah, cari tulisan <strong>Refresh token</strong>. Salin seluruh kode acak tersebut (biasanya diawali dengan <code>1//...</code>) dan tempelkan ke kolom Refresh Token di halaman Pengaturan LPPM ini.</li>
                </ol>
            </div>
            <div class="modal-footer bg-light" style="border-top: 3px solid var(--neu-black);">
                <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Tutup Panduan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Pilih Folder Tersimpan",
            allowClear: true
        });

        // Ekstraktor ID otomatis dari Link G-Drive
        $('#input_folder_link').on('input', function() {
            let link = $(this).val();
            let folderId = '';

            if (link.includes('drive.google.com')) {
                try {
                    // Ekstrak ID dari format https://drive.google.com/drive/folders/ID_FOLDER
                    let parts = link.split('/folders/');
                    if (parts.length > 1) {
                        folderId = parts[1].split('?')[0]; // Ambil karakter sebelum parameter URL ?
                    } else {
                        // Coba format alternatif (id=...)
                        let url = new URL(link);
                        folderId = url.searchParams.get('id');
                    }
                } catch (e) {
                    console.log('Error parsing URL');
                }
            }

            if (folderId) {
                $('#input_folder_id').val(folderId).removeClass('bg-light').addClass('bg-success text-white border-success');
            } else {
                $('#input_folder_id').val(link).removeClass('bg-success text-white border-success').addClass('bg-light text-dark');
            }
        });
    });
</script>
@endpush
