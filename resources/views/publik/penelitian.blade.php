@extends('layouts.guest')

@section('content')
<div class="main-content-landing pt-5 mt-5">
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5 neu-animate-up">
                <h1 class="display-4 font-weight-bold section-title-custom bg-light">DATA PENELITIAN</h1>
                <p class="h5 mt-3 text-muted">Aktivitas riset terkini dari para dosen hebat kami.</p>
            </div>

            <div class="card neu-card mb-5 bg-light p-4">
                <form action="{{ route('publik.penelitian') }}" method="GET" class="form-inline d-flex justify-content-center">
                    <label for="tahun" class="font-weight-bold mr-3">Filter Tahun:</label>
                    <select name="tahun" id="tahun" class="form-control mr-3" style="border: 2px solid #2d2d2d; border-radius: 8px;">
                        <option value="">Semua Tahun</option>
                        @foreach($tahuns as $t)
                            <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-search mr-2"></i>Tampilkan</button>
                </form>
            </div>

            @if($penelitian->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-microscope fa-4x text-muted mb-3"></i>
                    <p class="h4 text-muted">Tidak ada data penelitian yang ditemukan.</p>
                </div>
            @else
                <div class="row">
                    @foreach($penelitian as $proposal)
                        @php
                            $firstLogbook = $proposal->pelaksanaans->first();
                            $coverPhoto = $proposal->pelaksanaans->whereNotNull('foto')->first()->foto ?? null;
                        @endphp
                        <div class="col-lg-4 col-md-6 mb-4 neu-animate-up">
                            <div class="card card-feature h-100" style="border-radius: 12px; overflow: hidden; border: 2px solid #2d2d2d; box-shadow: 4px 4px 0 #2d2d2d;">
                                <div class="logbook-img-container" style="height: 250px; position: relative;">
                                    @if($coverPhoto)
                                        <img src="{{ asset('storage/' . $coverPhoto) }}" alt="Dokumentasi" class="w-100 h-100" style="object-fit: cover; cursor: pointer;" data-toggle="modal" data-target="#modalProposal{{ $proposal->id }}">
                                    @else
                                        <div class="bg-secondary d-flex align-items-center justify-content-center h-100 text-white">
                                            <i class="fas fa-image fa-3x"></i>
                                        </div>
                                    @endif
                                    <div style="position: absolute; bottom: 10px; right: 10px;">
                                        <button class="btn btn-sm btn-dark font-weight-bold" data-toggle="modal" data-target="#modalProposal{{ $proposal->id }}">
                                            <i class="fas fa-images"></i> {{ $proposal->pelaksanaans->whereNotNull('foto')->count() }} Foto
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-4 bg-white">
                                    <div class="badge badge-primary mb-3 px-3 py-2 text-white font-weight-bold">
                                        <i class="fas fa-calendar-alt mr-1"></i> {{ $firstLogbook ? \Carbon\Carbon::parse($firstLogbook->tanggal)->format('d M Y') : $proposal->tahun }}
                                    </div>
                                    <h4 class="mb-3 font-weight-bold" style="font-size: 20px;">
                                        {{ $proposal->judul ?? 'Kegiatan Penelitian' }}
                                    </h4>
                                    <p class="text-muted small">
                                        {{ Str::limit($firstLogbook->uraian ?? 'Tidak ada uraian kegiatan.', 120) }}
                                    </p>
                                </div>
                                <div class="card-footer bg-light border-top p-4 d-flex justify-content-between align-items-center" style="border-top: 2px solid #2d2d2d !important;">
                                    <span class="font-weight-bold text-dark small"><i class="fas fa-user-tie mr-1"></i> {{ $proposal->user->name ?? 'Dosen' }}</span>
                                    <button class="btn btn-sm btn-outline-dark font-weight-bold" data-toggle="modal" data-target="#modalProposal{{ $proposal->id }}">Detail</button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detail & Galeri -->
                        <div class="modal fade" id="modalProposal{{ $proposal->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                <div class="modal-content" style="border-radius: 12px; border: 2px solid #2d2d2d; box-shadow: 8px 8px 0 #2d2d2d;">
                                    <div class="modal-header bg-light" style="border-bottom: 2px solid #2d2d2d;">
                                        <h5 class="modal-title font-weight-bold">{{ $proposal->judul }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-4">
                                            <p class="font-weight-bold mb-1">Dosen Pengusul:</p>
                                            <p>{{ $proposal->user->name ?? '-' }}</p>
                                            <p class="font-weight-bold mb-1 mt-3">Tahun Pelaksanaan:</p>
                                            <p>{{ $proposal->tahun }}</p>
                                        </div>
                                        <hr style="border-top: 2px dashed #ccc;">
                                        <h6 class="font-weight-bold mb-3">Galeri Kegiatan (Logbook):</h6>
                                        <div class="row">
                                            @forelse($proposal->pelaksanaans as $log)
                                                @if($log->foto)
                                                    <div class="col-md-6 mb-4">
                                                        <a href="javascript:void(0)" onclick="showImageModal('{{ asset('storage/' . $log->foto) }}')" title="Klik untuk perbesar">
                                                            <img src="{{ asset('storage/' . $log->foto) }}" class="img-fluid rounded border mb-2" style="object-fit: cover; height: 200px; width: 100%;" alt="Dokumentasi">
                                                        </a>
                                                        <div class="text-muted small">
                                                            <strong>{{ \Carbon\Carbon::parse($log->tanggal)->format('d M Y') }}</strong><br>
                                                            {{ $log->uraian }}
                                                        </div>
                                                    </div>
                                                @endif
                                            @empty
                                                <div class="col-12 text-center text-muted">Belum ada dokumentasi.</div>
                                            @endforelse
                                        </div>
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
                    {{ $penelitian->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </section>
</div>

{{-- Lightbox Custom Overlay (bukan Bootstrap modal agar tidak konflik) --}}
<div id="lightboxOverlay" onclick="closeLightbox()" style="
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.88);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    cursor: zoom-out;
">
    <button onclick="closeLightbox()" style="
        position: absolute;
        top: 18px; right: 24px;
        background: none; border: none;
        color: #fff; font-size: 2.8rem;
        line-height: 1; cursor: pointer;
        text-shadow: 0 0 8px #000;
        z-index: 10000;
    ">&times;</button>
    <img id="lightboxImg" src="" alt="Zoom" onclick="event.stopPropagation()" style="
        max-width: 92vw;
        max-height: 90vh;
        object-fit: contain;
        border: 4px solid #fff;
        border-radius: 10px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.7);
        cursor: default;
    ">
</div>

<script>
    function showImageModal(src) {
        document.getElementById('lightboxImg').src = src;
        var overlay = document.getElementById('lightboxOverlay');
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightboxOverlay').style.display = 'none';
        document.getElementById('lightboxImg').src = '';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });
</script>
@endsection
