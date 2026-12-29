@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-wallet mr-2"></i>Anggaran LPPM</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Anggaran LPPM</div>
        </div>
    </div>

    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible show fade">
                <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>
                {{ session('error') }}</div>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-money-bill-wave mr-2"></i>Daftar Anggaran LPPM Per Tahun</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                        <i class="fas fa-plus mr-1"></i> Tambah Anggaran Tahun Baru
                    </button>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    Setelah menginput anggaran, LPPM akan menyusun rincian alokasi. Lakukan verifikasi cross-check sebelum diteruskan ke Direktur untuk disahkan.
                </p>
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-anggaran">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tahun</th>
                                <th>Status</th>
                                <th class="text-right">Total Anggaran</th>
                                <th class="text-right">Dialokasikan LPPM</th>
                                <th class="text-right">Sisa Anggaran PT</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($anggaran as $idx => $a)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong class="text-primary">{{ $a->tahun }}</strong></td>
                                <td>
                                    @if($a->is_active)
                                        <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Aktif</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Nonaktif (Ditutup)</span>
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($a->total_anggaran, 0, ',', '.') }}</td>
                                <td class="text-right">
                                    @if($a->rincian->count() > 0)
                                        <span class="{{ $a->total_alokasi > $a->total_anggaran ? 'text-danger' : 'text-success' }} font-weight-bold">
                                            Rp {{ number_format($a->total_alokasi, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-muted small"><i>Belum ada rincian</i></span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @php $sisa = $a->total_anggaran - $a->total_alokasi; @endphp
                                    <span class="{{ $sisa < 0 ? 'text-danger' : 'text-dark' }}">
                                        Rp {{ number_format($sisa, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center" style="gap: 5px;">
                                        {{-- Kelola Rincian --}}
                                        <a href="{{ route('wadir_ii.anggaran_rincian.index', ['tahun' => $a->tahun]) }}" 
                                           class="btn btn-info btn-sm"
                                           title="Kelola Pemetaan Rincian">
                                            <i class="fas fa-list-ul"></i> Kelola Pemetaan
                                        </a>

                                        {{-- Edit (Hanya jika aktif) --}}
                                        @if($a->is_active)
                                            <button class="btn btn-warning btn-sm"
                                                data-toggle="modal" data-target="#modalEdit{{ $a->id }}"
                                                title="Edit Total Anggaran">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif

                                        {{-- Aktif / Nonaktif --}}
                                        <form action="{{ route('wadir_ii.anggaran.toggle_status', $a->id) }}" method="POST" class="d-inline form-toggle-status">
                                            @csrf @method('PATCH')
                                            @if($a->is_active)
                                                <button type="button" class="btn btn-danger btn-sm btn-toggle"
                                                    data-title="Tutup Anggaran {{ $a->tahun }}?"
                                                    data-text="LPPM tidak akan bisa menggunakan anggaran ini lagi untuk pendanaan proposal."
                                                    data-btn-confirm="Ya, Tutup Anggaran"
                                                    data-color="#dc3545"
                                                    title="Tutup Anggaran">
                                                    <i class="fas fa-lock"></i> Tutup
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-success btn-sm btn-toggle"
                                                    data-title="Buka Anggaran {{ $a->tahun }}?"
                                                    data-text="Anggaran akan diaktifkan kembali dan LPPM bisa menggunakannya."
                                                    data-btn-confirm="Ya, Buka Anggaran"
                                                    data-color="#28a745"
                                                    title="Buka Anggaran">
                                                    <i class="fas fa-unlock"></i> Buka
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center p-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada data anggaran. Klik "Tambah Anggaran Tahun Baru".
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

</section>

{{-- MODAL TAMBAH ANGGARAN --}}
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" data-backdrop="false" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <form action="{{ route('wadir_ii.anggaran.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Tambah Anggaran Tahun Baru</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Tahun Anggaran <span class="text-danger">*</span></label>
                        <input type="number" name="tahun" class="form-control" min="2020" max="2100"
                            value="{{ date('Y') }}" required placeholder="Contoh: 2025">
                        <small class="text-muted">1 tahun hanya boleh 1 record anggaran.</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Total Anggaran PT untuk LPPM (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="total_anggaran" class="form-control" min="1" required
                            placeholder="Contoh: 200000000">
                        <small class="text-muted">Masukkan dalam satuan Rupiah (tanpa titik/koma).</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3"
                            placeholder="Catatan khusus untuk anggaran tahun ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT ANGGARAN --}}
@foreach($anggaran as $a)
@if($a->status !== 'disahkan')
<div class="modal fade" id="modalEdit{{ $a->id }}" tabindex="-1" role="dialog" data-backdrop="false" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <form action="{{ route('wadir_ii.anggaran.update', $a->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Anggaran {{ $a->tahun }}</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Tahun Anggaran <span class="text-danger">*</span></label>
                        <input type="number" name="tahun" class="form-control" value="{{ $a->tahun }}" required min="2020" max="2100">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Total Anggaran PT (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="total_anggaran" class="form-control" value="{{ $a->total_anggaran }}" required min="1">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ $a->catatan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#table-anggaran').DataTable({
            order: [[1, 'desc']],
            language: { emptyTable: 'Belum ada data anggaran.' }
        });

        // SweetAlert2 Confirmation for Toggle Status
        $('.btn-toggle').on('click', function() {
            let form = $(this).closest('form');
            let title = $(this).data('title');
            let text = $(this).data('text');
            let confirmText = $(this).data('btn-confirm');
            let confirmColor = $(this).data('color');

            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush

