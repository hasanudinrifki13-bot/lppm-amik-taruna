<?php

namespace App\Http\Controllers\WadirII;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\ProposalStatusNotification;

class WadirIIController extends Controller
{
    /**
     * Menampilkan dashboard Wadir II dengan daftar antrean pencairan.
     */
    public function dashboardWadir()
    {
        $antrean = Proposal::with(['user', 'anggaranRincian'])
            ->whereIn('status', ['pending', 'disetujui', 'revisi'])
            ->where('dana_pt', '>', 0)
            ->whereIn('status_keuangan', ['pending', 'menunggu', 'pengajuan_relokasi'])
            ->latest()
            ->get();

        return view('wadir_ii.dashboard', compact('antrean'));
    }

    /**
     * Memproses persetujuan dana PT Wadir II (Ada, Tidak Cukup, Relokasi).
     */
    public function prosesKeuangan(Request $request, $id)
    {
        $request->validate([
            'aksi'             => 'required|in:setujui,kembalikan',
            'dana_disetujui'   => 'nullable|numeric|min:0',
            'catatan_keuangan' => 'required|string|min:5',
        ]);

        $proposal = Proposal::findOrFail($id);

        $updateData = [
            'catatan_keuangan' => $request->catatan_keuangan,
        ];

        if ($request->aksi === 'setujui') {
            // Setujui → teruskan ke Direktur
            $updateData['status_keuangan'] = 'menunggu_direktur';
            $updateData['status_pencairan'] = 'menunggu';
            $updateData['dana_disetujui']   = $request->dana_disetujui ?? $proposal->dana_pt;
            $msg = 'Proposal disetujui dan diteruskan ke Direktur untuk pengesahan.';
            $notifType = 'wadir_approve';
        } else {
            // Kembalikan ke LPPM untuk ditinjau
            $updateData['status_keuangan'] = 'dikembalikan_lppm';
            $updateData['status_pencairan'] = 'menunggu';
            $updateData['dana_disetujui']   = 0;
            $msg = 'Proposal dikembalikan ke LPPM untuk ditinjau lebih lanjut.';
            $notifType = 'wadir_reject';
        }

        $proposal->update($updateData);

        if ($request->catatan_keuangan) {
            $proposal->appendKomentarThread('Wadir II', $request->catatan_keuangan);
        }

        try {
            if ($proposal->user) {
                $proposal->user->notify(new ProposalStatusNotification($proposal, $notifType));
            }
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim notifikasi Wadir II: ' . $e->getMessage());
        }

        return redirect()->route('wadir_ii.index')->with('success', $msg);
    }

    /**
     * Melihat riwayat pencairan yang sudah selesai / diproses.
     */
    public function riwayatPencairan()
    {
        $riwayat = Proposal::with('user')
            ->where('dana_pt', '>', 0)
            ->whereNotIn('status_keuangan', ['pending', 'menunggu'])
            ->latest()
            ->get();

        return view('wadir_ii.riwayat', compact('riwayat'));
    }

    /**
     * Mengubah keputusan pendanaan di riwayat.
     */
    public function updateRiwayat(Request $request, $id)
    {
        $request->validate([
            'aksi'             => 'required|in:setujui,kembalikan',
            'dana_disetujui'   => 'nullable|numeric|min:0',
            'catatan_keuangan' => 'required|string|min:5',
        ]);

        $proposal = Proposal::findOrFail($id);

        $updateData = [
            'catatan_keuangan' => $request->catatan_keuangan,
        ];

        if ($request->aksi === 'setujui') {
            $updateData['status_keuangan'] = 'menunggu_direktur';
            $updateData['status_pencairan'] = 'menunggu';
            $updateData['dana_disetujui']   = $request->dana_disetujui ?? $proposal->dana_pt;
        } else {
            $updateData['status_keuangan'] = 'dikembalikan_lppm';
            $updateData['status_pencairan'] = 'menunggu';
            $updateData['dana_disetujui']   = 0;
        }

        $proposal->update($updateData);

        if ($request->catatan_keuangan) {
            $proposal->appendKomentarThread('Wadir II', $request->catatan_keuangan);
        }

        return redirect()->route('wadir_ii.riwayat')->with('success', 'Keputusan pendanaan berhasil diperbarui.');
    }

    /**
     * Menampilkan detail proposal secara lengkap termasuk link Google Drive.
     */
    public function showProposal($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        return view('wadir_ii.show_proposal', compact('proposal'));
    }

    public function cetakBuktiPencairan($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        return Pdf::loadView('wadir_ii.cetak_bukti', compact('proposal'))
            ->setPaper('a5', 'landscape')
            ->stream('Kuitansi-' . time() . '.pdf');
    }
}
