<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proposal;
use App\Models\Pelaksanaan;
use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Publikasi (laporan akhir disetujui)
        $publikasi = Proposal::with('user')
            ->where('status_laporan', 'disetujui')
            ->latest()
            ->take(5)
            ->get();

        // 2. Penelitian terbaru (grouped by proposal)
        $logbooksPenelitian = Proposal::with(['user', 'pelaksanaans' => function($q) {
                $q->orderBy('tanggal', 'asc');
            }])
            ->where('jenis', 'penelitian')
            ->whereHas('pelaksanaans')
            ->latest()
            ->take(3)
            ->get();

        // 3. Pengabdian terbaru (grouped by proposal)
        $logbooksPengabdian = Proposal::with(['user', 'pelaksanaans' => function($q) {
                $q->orderBy('tanggal', 'asc');
            }])
            ->where('jenis', 'pengabdian')
            ->whereHas('pelaksanaans')
            ->latest()
            ->take(3)
            ->get();

        // 4. Pengumuman aktif
        $pengumuman = Announcement::where('is_active', true)
            ->where('tipe', 'pengumuman')
            ->latest()
            ->take(6)
            ->get();

        // 5. Berita aktif
        $berita = Announcement::where('is_active', true)
            ->where('tipe', 'berita')
            ->latest()
            ->take(6)
            ->get();

        $publikasiCount   = $publikasi->count();
        $penelitianCount  = $logbooksPenelitian->count();
        $pengabdianCount  = $logbooksPengabdian->count();
        $dosenCount       = \App\Models\User::where('role', 'dosen')->count();

        return view('welcome', compact(
            'publikasi',
            'logbooksPenelitian',
            'logbooksPengabdian',
            'pengumuman',
            'berita',
            'publikasiCount',
            'penelitianCount',
            'pengabdianCount',
            'dosenCount'
        ));
    }
}
