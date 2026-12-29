<?php

namespace App\Http\Controllers;

use App\Models\Pelaksanaan;
use App\Models\Proposal;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // 1. Mengambil logbook untuk kategori 'penelitian'
        // Gunakan 'proposal.user' karena user menempel pada proposal, bukan pelaksanaan
        $logbooksPenelitian = Pelaksanaan::with(['proposal.user'])
            ->whereHas('proposal', function($query) {
                $query->where('jenis', 'penelitian');
            })
            ->latest()
            ->get();

        // 2. Mengambil logbook untuk kategori 'pengabdian'
        $logbooksPengabdian = Pelaksanaan::with(['proposal.user'])
            ->whereHas('proposal', function($query) {
                $query->where('jenis', 'pengabdian');
            })
            ->latest()
            ->get();

        // 3. Mengambil data untuk publikasi
        $publikasi = Proposal::with('user')
            ->whereNotNull('file_laporan_akhir')
            ->latest()
            ->get();

        // Mengirimkan variabel ke view 'welcome'
        return view('welcome', compact('logbooksPenelitian', 'logbooksPengabdian', 'publikasi'));
    }
}
