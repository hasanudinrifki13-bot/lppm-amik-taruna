<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Pelaksanaan;
use App\Models\AnggaranRincianLppm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Notifications\ProposalStatusNotification;

class LppmController extends Controller
{
    /**
     * Menampilkan daftar semua proposal untuk divalidasi oleh LPPM (Tahap Awal)
     */
    public function index()
    {
        $proposals = Proposal::with('user')->latest()->get();

        // Rincian anggaran LPPM tahun ini untuk opsi sumber dana proposal (hanya yang aktif)
        $rincianAnggaran = AnggaranRincianLppm::whereHas('anggaranLppm', function($q) {
            $q->where('tahun', date('Y'))->where('is_active', true);
        })->orderBy('nama_rincian')->get();

        return view('Lppm.verifikasi', compact('proposals', 'rincianAnggaran'));
    }

    /**
     * Memproses persetujuan atau penolakan proposal (Tahap Awal)
     * Logika: Jika disetujui & sumber dana BUKAN internal_pt, otomatis isi data barcode ttd.
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'catatan'            => 'nullable|string',
            'action'             => 'required|in:setuju,tolak,minta_relokasi',
            'anggaran_rincian_id' => 'nullable|exists:anggaran_rincian_lppm,id',
        ]);

        $proposal = Proposal::findOrFail($id);
        
        $dataUpdate = [
            'catatan' => $request->catatan,
        ];

        if ($request->action == 'tolak') {
            $status = 'ditolak';
            $dataUpdate['status'] = $status;
            $pesan = 'Proposal telah ditolak.';
        } elseif ($request->action == 'setuju') {
            $status = 'disetujui';
            $dataUpdate['status'] = $status;
            // Jika ada dana PT, assign rincian
            if ($proposal->dana_pt > 0 && $request->anggaran_rincian_id) {
                $dataUpdate['anggaran_rincian_id'] = $request->anggaran_rincian_id;
            }
            $pesan = 'Proposal disetujui.';
        } elseif ($request->action == 'minta_relokasi') {
            $status = 'disetujui';
            $dataUpdate['status'] = $status;
            $dataUpdate['status_keuangan'] = 'pengajuan_relokasi'; // Custom status agar Wadir 2 tahu ini minta relokasi
            if ($proposal->dana_pt > 0 && $request->anggaran_rincian_id) {
                $dataUpdate['anggaran_rincian_id'] = $request->anggaran_rincian_id;
            }
            $pesan = 'Permintaan relokasi berhasil dikirim ke Wadir II.';
        }

        $proposal->update($dataUpdate);

        // Append ke thread komentar jika ada catatan
        if ($request->catatan) {
            $proposal->appendKomentarThread('LPPM', $request->catatan);
        }

        // MENGIRIM EMAIL NOTIFIKASI
        try {
            $notificationType = $status == 'disetujui' ? 'lppm_approve' : 'lppm_reject';
            if ($proposal->user) {
                $proposal->user->notify(new ProposalStatusNotification($proposal, $notificationType));
            }
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email persetujuan LPPM: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * LPPM mengkonfirmasi tawaran relokasi anggaran dari Wadir II.
     * - setuju_relokasi: LPPM setuju → status_keuangan = relokasi_disetujui_lppm → ke Direktur
     * - tolak_relokasi:  LPPM tolak → status_keuangan kembali ke 'pending' → Wadir II proses ulang
     */
    public function konfirmasiRelokasi(Request $request, $id)
    {
        $request->validate([
            'aksi_relokasi' => 'required|in:setuju_relokasi,tolak_relokasi',
            'catatan'       => 'nullable|string',
        ]);

        $proposal = Proposal::findOrFail($id);

        if ($request->aksi_relokasi == 'setuju_relokasi') {
            $proposal->update([
                'status_keuangan' => 'relokasi_disetujui_lppm',
                'catatan'         => $request->catatan, // Tetap isi kolom lama
            ]);
            $pesan = 'LPPM menyetujui relokasi anggaran. Proposal diteruskan ke Direktur untuk pengesahan.';
        } else {
            // Tolak relokasi: kembalikan ke Wadir II agar diproses ulang
            $proposal->update([
                'status_keuangan' => 'pending',
                'dana_disetujui'  => 0,
                'catatan'         => $request->catatan, // Tetap isi kolom lama
            ]);
            $pesan = 'LPPM menolak relokasi anggaran. Proposal dikembalikan ke Wadir II untuk diproses ulang.';
        }

        // Append ke thread komentar jika ada catatan
        if ($request->catatan) {
            $proposal->appendKomentarThread('LPPM', $request->catatan);
        }

        // Kirim notifikasi email
        try {
            if ($proposal->user) {
                $type = $request->aksi_relokasi == 'setuju_relokasi' ? 'wadir_approve' : 'wadir_reject';
                $proposal->user->notify(new ProposalStatusNotification($proposal, $type));
            }
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi konfirmasi relokasi: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', $pesan);
    }

    /* -------------------------- FITUR MONITORING & CRUD LOGBOOK -------------------------- */

    public function riwayatDosen()
    {
        $proposals = Proposal::with('user')->latest()->get();
        return view('Lppm.monitoring_riwayat', compact('proposals'));
    }

    public function showLogbook($id)
    {
        $proposal = Proposal::with(['user', 'pelaksanaans'])->findOrFail($id);
        return view('Lppm.monitoring_logbook', compact('proposal'));
    }

    public function storeManual(Request $request, $proposalId)
    {
        $request->validate([
            'tanggal'       => 'required|date',
            'uraian'        => 'required|string',
            'persentase'    => 'required|numeric|min:0|max:100',
            'komentar_lppm' => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('dokumentasi', 'local');
        }

        $log = Pelaksanaan::create([
            'proposal_id'   => $proposalId,
            'tanggal'       => $request->tanggal,
            'uraian'        => $request->uraian,
            'capaian'       => $request->persentase,
            'komentar_lppm' => $request->komentar_lppm,
            'foto'          => $path
        ]);

        if ($request->komentar_lppm) {
            $log->appendKomentarThread('LPPM', $request->komentar_lppm);
        }

        return redirect()->back()->with('success', 'Data logbook berhasil ditambahkan.');
    }

    public function updateManual(Request $request, $id)
    {
        $request->validate([
            'uraian'        => 'required|string',
            'komentar_lppm' => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $log = Pelaksanaan::findOrFail($id);
        $data = $request->only(['uraian', 'komentar_lppm']);

        if ($request->hasFile('foto')) {
            if ($log->foto) {
                Storage::disk('local')->delete($log->foto);
            }
            $data['foto'] = $request->file('foto')->store('dokumentasi', 'local');
        }

        $log->update($data);

        if ($request->komentar_lppm) {
            $log->appendKomentarThread('LPPM', $request->komentar_lppm);
        }

        return redirect()->back()->with('success', 'Data logbook diperbarui.');
    }

    public function destroyLogbook($id)
    {
        $log = Pelaksanaan::findOrFail($id);
        if ($log->foto) {
            Storage::disk('local')->delete($log->foto);
        }
        $log->delete();
        return redirect()->back()->with('success', 'Data logbook dihapus.');
    }

    /* -------------------------- FITUR LAPORAN AKHIR -------------------------- */

    public function laporanIndex()
    {
        $laporan = Proposal::with('user')
            ->whereIn('status_laporan', ['diproses', 'disetujui', 'revisi'])
            ->latest()
            ->get();

        return view('Lppm.VerifikasiLaporan', compact('laporan'));
    }

    /**
     * Memproses persetujuan/revisi laporan akhir
     * Logika: Jika disetujui, update kolom barcode_ttd sebagai tanda TTD Digital aktif.
     */
    public function laporanApprove(Request $request, $id)
    {
        $request->validate([
            'status_laporan'  => 'required|in:disetujui,revisi',
            'catatan_laporan' => 'nullable|string'
        ]);

        $proposal = Proposal::findOrFail($id);

        $updateData = [
            'status_laporan'  => $request->status_laporan,
            'catatan_laporan' => $request->catatan_laporan
        ];

        // Jika laporan akhir disetujui, isi barcode_ttd (untuk scan QR Laporan)
        if ($request->status_laporan == 'disetujui') {
            $updateData['barcode_ttd'] = 'LPR-' . strtoupper(Str::random(12));
            // Tambahan jika Anda punya flag khusus: $updateData['is_ttd_verified'] = true;
        }

        $proposal->update($updateData);

        // MENGIRIM EMAIL NOTIFIKASI LAPORAN AKHIR
        try {
            $notificationType = $request->status_laporan == 'disetujui' ? 'laporan_approve' : 'laporan_revisi';
            if ($proposal->user) {
                $proposal->user->notify(new ProposalStatusNotification($proposal, $notificationType));
            }
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email laporan akhir LPPM: ' . $e->getMessage());
        }

        $pesan = $request->status_laporan == 'disetujui'
            ? 'Laporan akhir disetujui.'
            : 'Laporan akhir dikembalikan untuk revisi.';

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * Mengatur Ketua LPPM yang aktif menjabat
     */
    public function setActiveKetua(Request $request)
    {
        $request->validate([
            'ketua_lppm_id' => 'required|exists:users,id'
        ]);

        \App\Models\Setting::updateOrCreate(
            ['key' => 'active_ketua_lppm_id'],
            ['value' => $request->ketua_lppm_id]
        );

        return redirect()->back()->with('success', 'Ketua LPPM aktif berhasil diperbarui.');
    }
}
