<?php

namespace App\Http\Controllers\WadirII;

use App\Http\Controllers\Controller;
use App\Models\AnggaranLppm;
use Illuminate\Http\Request;

class AnggaranLppmController extends Controller
{
    /**
     * Daftar semua anggaran LPPM per tahun.
     */
    public function index()
    {
        $anggaran = AnggaranLppm::with(['rincian', 'createdBy', 'verifiedBy', 'ratifiedBy'])
            ->orderByDesc('tahun')
            ->get();

        return view('wadir_ii.anggaran_lppm', compact('anggaran'));
    }

    /**
     * Simpan anggaran baru (1 tahun = 1 record).
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun'          => 'required|digits:4|integer|min:2020|max:2100|unique:anggaran_lppm,tahun',
            'total_anggaran' => 'required|numeric|min:1',
            'catatan'        => 'nullable|string',
        ], [
            'tahun.unique' => 'Anggaran untuk tahun ini sudah ada. Silakan edit yang sudah ada.',
        ]);

        AnggaranLppm::create([
            'tahun'          => $request->tahun,
            'total_anggaran' => $request->total_anggaran,
            'catatan'        => $request->catatan,
            'status'         => 'draft',
            'created_by'     => auth()->id(),
        ]);

        return redirect()->route('wadir_ii.anggaran.index')
            ->with('success', "Anggaran tahun {$request->tahun} berhasil disimpan. LPPM dapat mulai menyusun rincian.");
    }

    /**
     * Update anggaran (hanya bisa jika masih draft atau rincian_disusun).
     */
    public function update(Request $request, $id)
    {
        $anggaran = AnggaranLppm::findOrFail($id);

        if (!$anggaran->is_active) {
            return redirect()->back()->with('error', 'Anggaran yang sudah ditutup tidak dapat diubah.');
        }

        if (in_array($anggaran->status, ['disahkan'])) {
            return redirect()->back()->with('error', 'Anggaran yang sudah disahkan tidak dapat diubah.');
        }

        $request->validate([
            'tahun'          => 'required|digits:4|integer|min:2020|max:2100|unique:anggaran_lppm,tahun,' . $id,
            'total_anggaran' => 'required|numeric|min:1',
            'catatan'        => 'nullable|string',
        ]);

        $anggaran->update([
            'tahun'          => $request->tahun,
            'total_anggaran' => $request->total_anggaran,
            'catatan'        => $request->catatan,
        ]);

        return redirect()->route('wadir_ii.anggaran.index')
            ->with('success', 'Anggaran berhasil diperbarui.');
    }

    /**
     * Hapus anggaran (hanya jika masih draft).
     */
    public function destroy($id)
    {
        $anggaran = AnggaranLppm::findOrFail($id);

        if ($anggaran->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya anggaran berstatus Draft yang dapat dihapus.');
        }

        $anggaran->delete();

        return redirect()->route('wadir_ii.anggaran.index')
            ->with('success', 'Anggaran berhasil dihapus.');
    }

    /**
     * Wadir II memverifikasi rincian LPPM dan meneruskan ke Direktur.
     */
    public function verifikasi($id)
    {
        $anggaran = AnggaranLppm::with('rincian')->findOrFail($id);

        if ($anggaran->status !== 'rincian_disusun') {
            return redirect()->back()->with('error', 'Hanya anggaran yang rinciannya sudah disusun LPPM yang bisa diverifikasi.');
        }

        if ($anggaran->rincian->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada rincian anggaran dari LPPM. Minta LPPM menyusun rincian terlebih dahulu.');
        }

        $anggaran->update([
            'status'      => 'diverifikasi',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('wadir_ii.anggaran.index')
            ->with('success', "Rincian anggaran LPPM tahun {$anggaran->tahun} telah diverifikasi dan diteruskan ke Direktur untuk disahkan.");
    }

    /**
     * Wadir II menonaktifkan atau mengaktifkan anggaran tahunan.
     */
    public function toggleStatus($id)
    {
        $anggaran = AnggaranLppm::findOrFail($id);
        $anggaran->is_active = !$anggaran->is_active;
        $anggaran->save();

        $statusStr = $anggaran->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('wadir_ii.anggaran.index')
            ->with('success', "Anggaran tahun {$anggaran->tahun} berhasil {$statusStr}.");
    }
}
