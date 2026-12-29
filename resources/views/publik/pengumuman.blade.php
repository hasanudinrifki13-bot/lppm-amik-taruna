@extends('layouts.guest')

@section('content')
<div class="main-content-landing pt-5 mt-5">
    <section class="py-5" style="background: var(--neu-bg);">
        <div class="container">
            <div class="text-center mb-5 neu-animate-up">
                <h1 class="display-4 font-weight-bold section-title-custom bg-warning">PENGUMUMAN LPPM</h1>
                <p class="h5 mt-3 text-muted">Kumpulan pengumuman penting bagi sivitas akademika.</p>
            </div>

            <div class="card neu-card mb-5 bg-white p-4">
                <form action="{{ route('publik.pengumuman') }}" method="GET" class="form-inline d-flex justify-content-center">
                    <label for="tahun" class="font-weight-bold mr-3">Filter Tahun:</label>
                    <select name="tahun" id="tahun" class="form-control mr-3" style="border: 2px solid #2d2d2d; border-radius: 8px;">
                        <option value="">Semua Tahun</option>
                        @foreach($tahuns as $t)
                            <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-warning font-weight-bold"><i class="fas fa-search mr-2"></i>Tampilkan</button>
                </form>
            </div>

            @if($pengumuman->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-bullhorn fa-4x text-muted mb-3"></i>
                    <p class="h4 text-muted">Tidak ada pengumuman yang ditemukan.</p>
                </div>
            @else
                <div class="row">
                    @foreach($pengumuman as $item)
                        <div class="col-md-4 mb-4 neu-animate-up">
                            <div class="card h-100" style="border: 2px solid #2d2d2d; box-shadow: 4px 4px 0 #2d2d2d; border-radius: 12px; background: #fff;">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar" class="card-img-top" style="height: 200px; object-fit: cover; border-bottom: 2px solid #2d2d2d;">
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge badge-warning px-3 py-2 mb-3 align-self-start"><i class="fas fa-bullhorn mr-1"></i>PENGUMUMAN</span>
                                    <h5 class="font-weight-bold">{{ $item->judul }}</h5>
                                    <p class="text-muted small"><i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} &mdash; <i class="fas fa-user mr-1"></i> {{ $item->penulis }}</p>
                                    <p class="font-weight-normal">{{ Str::limit($item->konten, 150) }}</p>
                                    <div class="mt-auto pt-3 border-top">
                                        <button class="btn btn-sm btn-outline-dark font-weight-bold" data-toggle="modal" data-target="#modalPengumuman{{ $item->id }}">Baca Selengkapnya</button>
                                        @if($item->file_pdf)
                                            <a href="{{ asset('storage/' . $item->file_pdf) }}" target="_blank" class="btn btn-sm btn-danger font-weight-bold"><i class="fas fa-file-pdf"></i> PDF</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detail Pengumuman -->
                        <div class="modal fade" id="modalPengumuman{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                <div class="modal-content" style="border-radius: 12px; border: 2px solid #2d2d2d; box-shadow: 8px 8px 0 #2d2d2d;">
                                    <div class="modal-header bg-warning" style="border-bottom: 2px solid #2d2d2d;">
                                        <h5 class="modal-title font-weight-bold">{{ $item->judul }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-4">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded border mb-4 w-100" style="object-fit: contain; max-height: 400px;" alt="Gambar Pengumuman">
                                        @endif
                                        <div class="text-muted small mb-3">
                                            <i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} &nbsp;|&nbsp; 
                                            <i class="fas fa-user mr-1"></i> {{ $item->penulis }} &nbsp;|&nbsp; 
                                            <i class="fas fa-bullhorn mr-1"></i> Pengumuman
                                        </div>
                                        <div style="white-space: pre-line; font-size: 15px; line-height: 1.6;">
                                            {{ $item->konten }}
                                        </div>
                                        @if($item->file_pdf)
                                            <hr>
                                            <div class="mt-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <p class="font-weight-bold mb-0"><i class="fas fa-paperclip mr-1"></i> Lampiran Dokumen:</p>
                                                    <a href="{{ asset('storage/' . $item->file_pdf) }}" target="_blank" class="btn btn-sm btn-danger font-weight-bold"><i class="fas fa-external-link-alt mr-1"></i> Buka di Tab Baru</a>
                                                </div>
                                                <iframe src="{{ asset('storage/' . $item->file_pdf) }}" style="width:100%; height:500px; border:2px solid #2d2d2d; border-radius:8px;" frameborder="0">
                                                    <p>Browser Anda tidak mendukung preview PDF. <a href="{{ asset('storage/' . $item->file_pdf) }}" target="_blank">Klik di sini untuk membuka.</a></p>
                                                </iframe>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer bg-light" style="border-top: 2px solid #2d2d2d;">
                                        <button type="button" class="btn btn-dark font-weight-bold" data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $pengumuman->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
