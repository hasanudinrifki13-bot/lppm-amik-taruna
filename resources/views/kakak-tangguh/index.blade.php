@extends('layouts.app')
@section('content')
<section class="section">
    <div class="section-header"><h1>Ekspor Kakak Tangguh</h1></div>
    <div class="section-body">
        <p class="text-muted">Usulan yang sudah mengunggah laporan akhir. Centang yang mau diekspor, lalu unduh Excel format Kakak Tangguh untuk diupload ke Kakak Tangguh.</p>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form method="POST" action="{{ route('kakak-tangguh.export') }}">
            @csrf
            <div class="card"><div class="card-header"><h4>Daftar Usulan</h4></div>
            <div class="card-body p-0"><div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead><tr><th></th><th>Pengaju</th><th>Judul</th><th>Jenis</th><th>Status Laporan</th><th>Data Kakak Tangguh</th><th></th></tr></thead>
                    <tbody>
                    @forelse($proposals as $p)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $p->id }}" checked></td>
                            <td>{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->judul }}</td>
                            <td>{{ $p->jenis }}</td>
                            <td>{{ $p->status_laporan ?? '-' }}</td>
                            <td>@php $kurang = \App\Http\Controllers\KakakTangguhController::kekurangan($p); @endphp
                            @if(!$p->kakak_tangguh_data)<span class="badge badge-warning">Belum diisi</span>
                            @elseif($kurang)<span class="badge badge-warning" title="{{ implode(', ', $kurang) }}">Kurang {{ count($kurang) }} kolom</span>
                            @else<span class="badge badge-success">Lengkap</span>@endif</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('kakak-tangguh.form', $p->id) }}">Lengkapi</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">Belum ada usulan dengan laporan akhir.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div></div></div>
            <button class="btn btn-primary btn-lg" {{ $proposals->isEmpty() ? 'disabled' : '' }}>
                <i class="fas fa-file-excel mr-1"></i> Ekspor Excel Kakak Tangguh
            </button>
        </form>
    </div>
</section>
@endsection
