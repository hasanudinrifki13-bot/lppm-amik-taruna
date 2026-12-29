<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Proposal;
use App\Models\Pelaksanaan;

class PublicController extends Controller
{
    public function berita(Request $request)
    {
        $query = Announcement::where('is_active', true)->where('tipe', 'berita');
        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('created_at', $request->tahun);
        }
        $berita = $query->latest()->paginate(9);
        $tahuns = Announcement::selectRaw('YEAR(created_at) as tahun')->where('tipe', 'berita')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        
        return view('publik.berita', compact('berita', 'tahuns'));
    }

    public function pengumuman(Request $request)
    {
        $query = Announcement::where('is_active', true)->where('tipe', 'pengumuman');
        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('created_at', $request->tahun);
        }
        $pengumuman = $query->latest()->paginate(9);
        $tahuns = Announcement::selectRaw('YEAR(created_at) as tahun')->where('tipe', 'pengumuman')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        
        return view('publik.pengumuman', compact('pengumuman', 'tahuns'));
    }

    public function penelitian(Request $request)
    {
        $query = Proposal::with(['user', 'pelaksanaans' => function($q) {
                $q->orderBy('tanggal', 'asc');
            }])
            ->where('jenis', 'penelitian')
            ->whereHas('pelaksanaans'); // Hanya proposal yang ada logbook
            
        if ($request->has('tahun') && $request->tahun != '') {
            $query->where('tahun', $request->tahun);
        }
        
        $penelitian = $query->latest('created_at')->paginate(9);
        $tahuns = Proposal::where('jenis', 'penelitian')
            ->whereHas('pelaksanaans')
            ->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
            
        return view('publik.penelitian', compact('penelitian', 'tahuns'));
    }

    public function pengabdian(Request $request)
    {
        $query = Proposal::with(['user', 'pelaksanaans' => function($q) {
                $q->orderBy('tanggal', 'asc');
            }])
            ->where('jenis', 'pengabdian')
            ->whereHas('pelaksanaans'); // Hanya proposal yang ada logbook
            
        if ($request->has('tahun') && $request->tahun != '') {
            $query->where('tahun', $request->tahun);
        }
        
        $pengabdian = $query->latest('created_at')->paginate(9);
        $tahuns = Proposal::where('jenis', 'pengabdian')
            ->whereHas('pelaksanaans')
            ->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
            
        return view('publik.pengabdian', compact('pengabdian', 'tahuns'));
    }
}
