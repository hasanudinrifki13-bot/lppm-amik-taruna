<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\AnggaranLppm;
use App\Notifications\ProposalStatusNotification;
use Illuminate\Http\Request;

class DirekturController extends Controller
{
    /**
     * Daftar proposal yang menunggu pengesahan Direktur.
     * Meliputi: (1) Wadir II bilang "Ada" → menunggu_direktur
     *           (2) LPPM setuju relokasi → relokasi_disetujui_lppm
     */
    public function antreanPengesahan()
    {
        $antrean = Proposal::with('user')
            ->whereIn('status_keuangan', ['menunggu_direktur', 'relokasi_disetujui_lppm'])
            ->where('dana_pt', '>', 0)
            ->latest()
            ->get();

        return view('direktur.pengesahan', compact('antrean'));
    }

    /**
     * Direktur mengesahkan pendanaan anggaran.
     * Jika disahkan → status_keuangan = 'disahkan', status_pencairan = 'selesai'
     */
    public function sahkan(Request $request, $id)
    {
        $request->validate([
            'catatan_direktur' => 'required|string|min:5',
        ]);

        $proposal = Proposal::findOrFail($id);

        $proposal->update([
            'status_keuangan'  => 'disahkan',
            'status_pencairan' => 'selesai',
            'catatan_direktur' => $request->catatan_direktur,
        ]);

        if ($request->catatan_direktur) {
            $proposal->appendKomentarThread('Direktur', $request->catatan_direktur);
        }

        // Notifikasi email ke dosen pengaju
        try {
            if ($proposal->user) {
                $proposal->user->notify(new ProposalStatusNotification($proposal, 'wadir_approve'));
            }
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi pengesahan direktur: ' . $e->getMessage());
        }

        return redirect()->route('direktur.pengesahan')->with('success', 'Pendanaan berhasil disahkan oleh Direktur.');
    }

    /**
     * Update catatan/keputusan pengesahan yang sudah disahkan.
     * Direktur dapat mengkoreksi catatan pengesahan jika diperlukan.
     */
    public function editPengesahan(Request $request, $id)
    {
        $request->validate([
            'status_keuangan'  => 'required|in:disahkan,batal,tolak',
            'catatan_direktur' => 'required|string|min:5',
        ]);

        $proposal = Proposal::where('status_keuangan', 'disahkan')->findOrFail($id);

        if ($request->status_keuangan === 'batal') {
            $proposal->update([
                'status_keuangan'  => 'menunggu_direktur',
                'status_pencairan' => 'pending',
                'catatan_direktur' => $request->catatan_direktur,
            ]);
            $msg = 'Pengesahan dibatalkan. Proposal dikembalikan ke Antrean Pengesahan.';
        } elseif ($request->status_keuangan === 'tolak') {
            $proposal->update([
                'status_keuangan'  => 'revisi', // Status 'revisi' digunakan untuk penolakan pendanaan
                'status_pencairan' => 'pending',
                'catatan_direktur' => $request->catatan_direktur,
            ]);
            $msg = 'Proposal ditolak. Status dikembalikan ke pengusul.';
        } else {
            $proposal->update([
                'catatan_direktur' => $request->catatan_direktur,
            ]);
            $msg = 'Catatan pengesahan berhasil diperbarui.';
        }

        if ($request->catatan_direktur) {
            $proposal->appendKomentarThread('Direktur', $request->catatan_direktur);
        }

        return redirect()->route('direktur.riwayat_pengesahan')->with('success', $msg);
    }

    /**
     * Riwayat pengesahan yang sudah dilakukan Direktur.
     */
    public function riwayat()
    {
        $riwayat = Proposal::with('user')
            ->where('status_keuangan', 'disahkan')
            ->where('dana_pt', '>', 0)
            ->latest()
            ->get();

        return view('direktur.riwayat_pengesahan', compact('riwayat'));
    }

    /**
     * Daftar anggaran LPPM yang menunggu pengesahan Direktur.
     */
    public function daftarAnggaranLppm()
    {
        $anggaran = AnggaranLppm::with(['rincian', 'createdBy', 'verifiedBy'])
            ->orderByDesc('tahun')
            ->get();

        return view('direktur.anggaran_lppm', compact('anggaran'));
    }

    /**
     * Direktur mengesahkan rincian anggaran LPPM.
     */
    public function ratifyAnggaran(Request $request, $id)
    {
        $anggaran = AnggaranLppm::findOrFail($id);

        if ($anggaran->status !== 'diverifikasi') {
            return redirect()->back()->with('error', 'Hanya anggaran yang sudah diverifikasi Wadir II yang dapat disahkan.');
        }

        $anggaran->update([
            'status'      => 'disahkan',
            'ratified_by' => auth()->id(),
            'ratified_at' => now(),
        ]);

        return redirect()->route('direktur.anggaran_lppm')
            ->with('success', "Anggaran LPPM tahun {$anggaran->tahun} berhasil disahkan.");
    }
}
