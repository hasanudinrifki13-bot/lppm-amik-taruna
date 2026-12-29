<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\Request;

class LaporanAkhirController extends Controller
{
    public function index()
    {
        // Hanya menampilkan proposal yang sudah punya surat tugas (sudah jalan)
        $proposals = Proposal::with('pelaksanaans')
                    ->where('user_id', auth()->id())
                    ->whereNotNull('nomor_surat_tugas')
                    ->get();
        return view('Dosen.laporan.index', compact('proposals'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'file_laporan' => 'required|mimes:pdf|max:10240', // Maks 10MB
        ]);

        $proposal = Proposal::with('pelaksanaans')->where('user_id', auth()->id())->findOrFail($id);

        // Validasi: progres logbook harus sudah 100%
        $totalCapaian = $proposal->pelaksanaans->sum('capaian');
        if ($totalCapaian < 100) {
            return back()->withErrors([
                'file_laporan' => 'Laporan akhir hanya dapat diunggah jika progres logbook kegiatan sudah mencapai 100%. Progres Anda saat ini: ' . $totalCapaian . '%.',
            ])->withInput();
        }

        if ($request->hasFile('file_laporan')) {
            $path = $request->file('file_laporan')->store('laporan_akhir', 'local');
            $proposal->update([
                'file_laporan_akhir' => $path,
                'status_laporan' => 'diproses'
            ]);
        }

        return back()->with('success', 'Laporan akhir berhasil diunggah dan sedang ditinjau LPPM.');
    }
}
