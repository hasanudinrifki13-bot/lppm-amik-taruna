<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnggaranLppm;
use App\Models\AnggaranRincianLppm;
use Illuminate\Http\Request;

class RincianAnggaranController extends Controller
{
    /**
     * LPPM melihat halaman manajemen rincian anggaran per tahun.
     */
    public function index(Request $request)
    {
        // Ambil semua anggaran yang masih aktif (dibuka oleh Wadir II)
        $daftarAnggaran = AnggaranLppm::where('is_active', true)->orderByDesc('tahun')->get();

        // Tahun yang dipilih (default: tahun terbaru)
        $tahunDipilih = $request->tahun ?? optional($daftarAnggaran->first())->tahun;

        $anggaran = $daftarAnggaran->firstWhere('tahun', $tahunDipilih);

        if ($anggaran) {
            $anggaran->load('rincian');
        }

        return view('Lppm.anggaran_rincian', compact('daftarAnggaran', 'anggaran', 'tahunDipilih'));
    }

    public function wadirIndex(Request $request)
    {
        // Wadir II melihat semua anggaran
        $daftarAnggaran = AnggaranLppm::orderByDesc('tahun')->get();

        $tahunDipilih = $request->tahun ?? optional($daftarAnggaran->first())->tahun;
        $anggaran = $daftarAnggaran->firstWhere('tahun', $tahunDipilih);

        if ($anggaran) {
            $anggaran->load('rincian');
        }

        return view('wadir_ii.anggaran_rincian', compact('daftarAnggaran', 'anggaran', 'tahunDipilih'));
    }

    /**
     * Wadir II menambah rincian baru ke anggaran tahun tertentu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'anggaran_lppm_id' => 'required|exists:anggaran_lppm,id',
            'nama_rincian'     => 'required|string|max:100',
            'jumlah_alokasi'   => 'required|numeric|min:0',
            'keterangan'       => 'nullable|string',
        ]);

        $anggaran = AnggaranLppm::findOrFail($request->anggaran_lppm_id);

        if (!$anggaran->is_active) {
            return redirect()->back()->with('error', 'Anggaran ini sudah ditutup.');
        }
        if ($anggaran->status === 'disahkan') {
            return redirect()->back()->with('error', 'Anggaran yang sudah disahkan tidak dapat diubah rinciannya.');
        }

        $urutanMax = $anggaran->rincian()->max('urutan') ?? 0;

        AnggaranRincianLppm::create([
            'anggaran_lppm_id' => $request->anggaran_lppm_id,
            'nama_rincian'     => $request->nama_rincian,
            'jumlah_alokasi'   => $request->jumlah_alokasi,
            'jumlah_terpakai'  => 0,
            'keterangan'       => $request->keterangan,
            'urutan'           => $urutanMax + 1,
        ]);

        if ($anggaran->status === 'draft') {
            $anggaran->update(['status' => 'rincian_disusun']);
        }

        return redirect()->route('wadir_ii.anggaran_rincian.index', ['tahun' => $anggaran->tahun])
            ->with('success', "Rincian \"{$request->nama_rincian}\" berhasil ditambahkan.");
    }

    /**
     * Wadir II mengupdate rincian (alokasi atau realisasi/terpakai).
     */
    public function update(Request $request, $id)
    {
        $rincian = AnggaranRincianLppm::with('anggaranLppm')->findOrFail($id);

        if (!$rincian->anggaranLppm->is_active) {
            return redirect()->back()->with('error', 'Anggaran ini sudah ditutup.');
        }
        if ($rincian->anggaranLppm->status === 'disahkan') {
            return redirect()->back()->with('error', 'Anggaran yang sudah disahkan tidak dapat diubah.');
        }

        $request->validate([
            'nama_rincian'    => 'required|string|max:100',
            'jumlah_alokasi'  => 'required|numeric|min:0',
            'jumlah_terpakai' => 'required|numeric|min:0',
            'keterangan'      => 'nullable|string',
        ]);

        $rincian->update([
            'nama_rincian'    => $request->nama_rincian,
            'jumlah_alokasi'  => $request->jumlah_alokasi,
            'jumlah_terpakai' => $request->jumlah_terpakai,
            'keterangan'      => $request->keterangan,
        ]);

        return redirect()->route('wadir_ii.anggaran_rincian.index', ['tahun' => $rincian->anggaranLppm->tahun])
            ->with('success', "Rincian \"{$rincian->nama_rincian}\" berhasil diperbarui.");
    }

    /**
     * Wadir II menghapus rincian.
     */
    public function destroy($id)
    {
        $rincian = AnggaranRincianLppm::with('anggaranLppm')->findOrFail($id);
        $tahun   = $rincian->anggaranLppm->tahun;

        if (!$rincian->anggaranLppm->is_active) {
            return redirect()->back()->with('error', 'Anggaran ini sudah ditutup.');
        }
        if ($rincian->anggaranLppm->status === 'disahkan') {
            return redirect()->back()->with('error', 'Anggaran yang sudah disahkan tidak dapat diubah.');
        }

        $nama = $rincian->nama_rincian;
        $rincian->delete();

        return redirect()->route('wadir_ii.anggaran_rincian.index', ['tahun' => $tahun])
            ->with('success', "Rincian \"{$nama}\" berhasil dihapus.");
    }
}
