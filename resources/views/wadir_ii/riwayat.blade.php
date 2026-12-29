@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Riwayat Persetujuan Pendanaan</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Riwayat Persetujuan</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Arsip Persetujuan Selesai</h2>
        <p class="section-lead">Daftar semua proposal yang telah berhasil diverifikasi dan disetujui pendanaannya oleh Direktur.</p>

        <div class="card card-success">
            <div class="card-header">
                <h4>Data Proposal Disetujui</h4>
                <div class="card-header-action">
                    <span class="badge badge-success px-3 py-2">Total Selesai: {{ $riwayat->count() }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table-riwayat">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Pengusul</th>
                                <th>Judul Proposal</th>
                                <th>Dana PT Disetujui</th>
                                <th>Status Keuangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $index => $r)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $r->user->name }}</strong><br>
                                    <small class="text-muted">{{ $r->user->prodi ?? 'Prodi tidak terdata' }}</small>
                                </td>
                                <td>
                                    <span class="font-weight-600">{{ $r->judul }}</span><br>
                                    <small class="text-muted italic">Disetujui pada: {{ $r->updated_at->format('d/m/Y') }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="text-success font-weight-bold">
                                        Rp {{ number_format($r->dana_pt, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    {!! $r->status_keuangan_label !!}
                                    @if($r->status_keuangan == 'disetujui' || $r->status_keuangan == 'relokasi')
                                        <div class="mt-1">
                                            <span class="badge badge-success px-2 py-1" style="font-size: 10px;">
                                                Disetujui: Rp {{ number_format($r->dana_disetujui, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                    @if($r->catatan)
                                        <div class="mt-1"><small class="text-info"><strong>Catatan LPPM:</strong> {{ $r->catatan }}</small></div>
                                    @endif
                                    @if($r->catatan_keuangan)
                                        <div class="mt-1"><small class="text-success"><strong>Catatan Anda:</strong> {{ $r->catatan_keuangan }}</small></div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="dropdown d-inline">
                                        <button class="btn btn-primary btn-sm dropdown-toggle shadow-sm" type="button" data-toggle="dropdown">
                                            <i class="fas fa-cog"></i> Opsi
                                        </button>
                                        <div class="dropdown-menu shadow-lg">
                                            <a class="dropdown-item has-icon" href="{{ route('wadir_ii.proposal.show', $r->id) }}">
                                                <i class="fas fa-eye text-primary"></i> Detail Proposal
                                            </a>
                                            <a class="dropdown-item has-icon" href="#" data-toggle="modal" data-target="#modalEdit{{ $r->id }}">
                                                <i class="fas fa-edit text-warning"></i> Edit Keputusan
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center p-5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon bg-light text-muted"><i class="fas fa-archive"></i></div>
                                        <h2>Belum ada riwayat</h2>
                                        <p class="lead">Proposal yang telah disetujui pendanaannya akan diarsipkan secara otomatis di sini.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke border-top">
                <small class="text-muted italic">* Riwayat ini bersifat permanen untuk keperluan audit internal PT.</small>
            </div>
        </div>
    </div>
</section>

{{-- Modal Edit Riwayat Direktur --}}
@foreach($riwayat as $r)
<div class="modal fade" id="modalEdit{{ $r->id }}" tabindex="-1" role="dialog" data-backdrop="false" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-lg border-0">
            <form action="{{ route('wadir_ii.riwayat.update', $r->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Ubah Keputusan Pendanaan</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    {{-- Info Proposal --}}
                    <div class="p-3 mb-3 rounded" style="background: #f8f9fa; border-left: 4px solid #f6c23e;">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="small text-muted font-weight-bold mb-1">JUDUL PROPOSAL</div>
                                <div class="font-weight-bold text-dark">{{ $r->judul }}</div>
                                <small class="text-muted">
                                    <i class="fas fa-user mr-1"></i>{{ $r->user->name }} &bull;
                                    <span class="badge badge-info">{{ ucfirst($r->jenis) }}</span>
                                </small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="small text-muted font-weight-bold mb-1">DANA PT DIAJUKAN</div>
                                <div class="h5 text-warning font-weight-bold mb-0">Rp {{ number_format($r->dana_pt, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Input dana yang disetujui --}}
                    <div class="form-group">
                        <label class="font-weight-bold">Dana yang Disetujui <span class="text-muted small">(opsional, default = penuh)</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="text" name="dana_disetujui" class="form-control input-rupiah"
                                value="{{ $r->dana_disetujui ? number_format($r->dana_disetujui, 0, ',', '.') : number_format($r->dana_pt, 0, ',', '.') }}">
                        </div>
                        <small class="text-muted">Isi jumlah yang disetujui, atau biarkan sesuai pengajuan jika disetujui penuh.</small>
                    </div>

                    {{-- Riwayat komentar --}}
                    @if($r->komentar_thread && is_array($r->komentar_thread) && count($r->komentar_thread) > 0)
                        <div class="mb-3">
                            <label class="font-weight-bold text-dark mb-1">Riwayat Komentar:</label>
                            <div class="p-2 bg-light rounded border" style="max-height: 120px; overflow-y: auto;">
                                @foreach($r->komentar_thread as $komentar)
                                    <div class="mb-2">
                                        <strong class="text-{{ $komentar['pengirim'] == 'LPPM' ? 'primary' : ($komentar['pengirim'] == 'Wadir II' ? 'warning' : 'success') }}">{{ $komentar['pengirim'] }}</strong>
                                        <small class="text-muted">({{ \Carbon\Carbon::parse($komentar['waktu'])->format('d M Y H:i') }})</small><br>
                                        <span style="font-size: 0.9em;">{{ $komentar['pesan'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($r->catatan)
                        <div class="mb-3">
                            <label class="font-weight-bold text-dark mb-1">Komentar LPPM:</label>
                            <div class="p-2 bg-light rounded border">
                                <strong class="text-primary">LPPM</strong><br>
                                <span style="font-size: 0.9em;">{{ $r->catatan }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="form-group">
                        <label class="font-weight-bold">Komentar Wadir II <span class="text-danger">*</span></label>
                        <textarea name="catatan_keuangan" class="form-control" rows="3" required
                            placeholder="Berikan alasan atau komentar keputusan ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="aksi" value="kembalikan" class="btn btn-warning text-dark font-weight-bold"
                        onclick="return confirm('Kembalikan proposal ini ke LPPM untuk ditinjau ulang?')">
                        <i class="fas fa-undo mr-1"></i> Kembalikan ke LPPM
                    </button>
                    <button type="submit" name="aksi" value="setujui" class="btn btn-success font-weight-bold">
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
    .italic { font-style: italic; }
    .empty-state-icon {
        width: 80px;
        height: 80px;
        line-height: 80px;
        border-radius: 50%;
        margin: 0 auto 20px;
        font-size: 40px;
    }
</style>
@endsection

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $("#table-riwayat").DataTable({
            "language": {
                "emptyTable": "Belum ada riwayat persetujuan pendanaan."
            }
        });

        $('.select-aksi-edit').on('change', function() {
            var id = $(this).data('id');
            var maxDana = $(this).data('dana');
            var val = $(this).val();
            var groupDana = $('#group_dana_edit_' + id);
            var inputDana = $('#input_dana_edit_' + id);

            if (val === 'ada') {
                groupDana.removeClass('d-none');
                inputDana.val(maxDana);
                inputDana.prop('readonly', true);
                inputDana.prop('required', true);
            } else if (val === 'relokasi') {
                groupDana.removeClass('d-none');
                if(!inputDana.val() || inputDana.val() == 0 || inputDana.val() == maxDana) {
                    inputDana.val('');
                }
                inputDana.prop('readonly', false);
                inputDana.prop('required', true);
            } else {
                groupDana.addClass('d-none');
                inputDana.prop('required', false);
            }
        });
    });
</script>
@endpush
