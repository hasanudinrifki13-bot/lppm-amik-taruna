@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Edit Profile</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Edit Profile</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Hai, {{ $user->name }}!</h2>
        <p class="section-lead">
            Ubah informasi tentang diri Anda di halaman ini. NIDN/NIM tidak dapat diubah oleh pengguna.
        </p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-12 col-lg-7">
                <div class="card neu-card">
                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="needs-validation" novalidate="">
                        @csrf
                        @method('patch')
                        
                        <div class="card-header bg-primary text-white">
                            <h4>Profil Pengguna</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">                               
                                <div class="form-group col-md-6 col-12">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <input type="file" id="fotoProfilInput" name="foto_profil" accept="image/*" class="d-none">
                                <div class="form-group col-md-6 col-12">
                                    <label>{{ $user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}</label>
                                    <input type="text" class="form-control bg-light" value="{{ $user->nidn ?? '-' }}" readonly>
                                    <small class="text-muted">{{ $user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }} digunakan sebagai username login dan tidak dapat diubah.</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label>Nomor HP (WhatsApp)</label>
                                    <input type="text" class="form-control" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
                                    <small class="text-muted">Awali dengan 08... atau 628... (Opsional)</small>
                                    @error('no_hp')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                @if($user->role == 'mahasiswa')
                                    <div class="form-group col-md-6 col-12">
                                        <label>Program Studi (Prodi)</label>
                                        <input type="text" class="form-control" name="prodi" value="{{ old('prodi', $user->prodi) }}">
                                        @error('prodi')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @else
                                    <div class="form-group col-md-6 col-12">
                                        <label>Jabatan / Keterangan</label>
                                        <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}">
                                        @error('jabatan')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                <div class="form-group col-md-6 col-12">
                                    <label>Role</label>
                                    <input type="text" class="form-control bg-light text-uppercase" value="{{ $user->role }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary btn-lg font-weight-bold">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>

                {{-- Ubah Password --}}
                <div class="card neu-card mt-4">
                    <form method="post" action="{{ route('password.update') }}" class="needs-validation" novalidate="">
                        @csrf
                        @method('put')
                        
                        <div class="card-header bg-dark text-white">
                            <h4>Ubah Kata Sandi</h4>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>
                            
                            <div class="form-group">
                                <label>Kata Sandi Saat Ini</label>
                                <input type="password" class="form-control" name="current_password" required autocomplete="current-password">
                                @error('current_password', 'updatePassword')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label>Kata Sandi Baru</label>
                                <input type="password" class="form-control" name="password" required autocomplete="new-password">
                                @error('password', 'updatePassword')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label>Konfirmasi Kata Sandi Baru</label>
                                <input type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                @error('password_confirmation', 'updatePassword')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-dark btn-lg font-weight-bold">Update Kata Sandi</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-12 col-md-12 col-lg-5">
                <div class="card profile-widget neu-card" style="margin-top: 50px; overflow: visible !important;">
                    <div class="profile-widget-header">
                        @if($user->foto_profil)<img alt="Foto profil" src="{{ asset('uploads/' . $user->foto_profil) }}" class="rounded-circle profile-widget-picture" title="Klik untuk ganti foto profil" onclick="document.getElementById('fotoProfilInput').click()" style="cursor:pointer;width:120px;height:120px;object-fit:cover;border:3px solid #fff;box-shadow:0 12px 28px rgba(12,36,26,.18);margin-top:-60px;">@else<span class="rounded-circle profile-widget-picture" title="Klik untuk ganti foto profil" onclick="document.getElementById('fotoProfilInput').click()" style="cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:120px;height:120px;background:#1a9c5b;color:#fff;font-size:42px;font-weight:700;border:3px solid #fff;box-shadow:0 12px 28px rgba(12,36,26,.18);margin-top:-60px;">{{ strtoupper(substr($user->name,0,1)) }}</span>@endif
                    </div>
                    <div class="profile-widget-description">
                        <div class="profile-widget-name text-dark font-weight-bold h5">
                            {{ $user->name }} 
                            <div class="text-muted d-inline font-weight-normal">
                                <div class="slash"></div> {{ strtoupper($user->role) }}
                            </div>
                        </div>
                        <ul class="list-unstyled user-details list-unstyled-border mt-4">
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title font-weight-bold">Email</div>
                                    <div class="text-muted">{{ $user->email }}</div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title font-weight-bold">{{ $user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}</div>
                                    <div class="text-muted">{{ $user->nidn ?? 'Tidak Ada' }}</div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title font-weight-bold">Nomor WhatsApp</div>
                                    <div class="text-muted">{{ $user->no_hp ?? 'Tidak Ada' }}</div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title font-weight-bold">{{ $user->role == 'mahasiswa' ? 'Program Studi' : 'Jabatan' }}</div>
                                    <div class="text-muted">
                                        @if($user->role == 'mahasiswa')
                                            {{ $user->prodi ?? 'Belum Diisi' }}
                                        @else
                                            {{ $user->jabatan ?? 'Belum Diisi' }}
                                        @endif
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

@if(session('status') === 'profile-updated' || session('status') === 'password-updated')
    @push('scripts')
        <script>
            Swal.fire({
                icon: 'success',
                title: 'BERHASIL!',
                text: 'Profil Anda telah berhasil diperbarui.',
                customClass: { popup: 'swal2-neubrutalism' }
            });
        </script>
    @endpush
@endif
@push('scripts')
<script>
document.getElementById('fotoProfilInput')?.addEventListener('change', function () {
    if (this.files.length) this.form.submit();
});
</script>
@endpush
@endsection
