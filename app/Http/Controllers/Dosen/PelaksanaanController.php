<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Pelaksanaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class PelaksanaanController extends Controller
{
    // List proposal yang sudah punya surat tugas
    public function index()
    {
        $proposals = Proposal::where('user_id', auth()->id())
            ->whereNotNull('nomor_surat_tugas')
            ->get();
        return view('Dosen.pelaksanaan.index', compact('proposals'));
    }

    // Halaman detail catatan kegiatan untuk 1 proposal tertentu
    public function detail($id)
    {
        $proposal = Proposal::with('pelaksanaans')->where('user_id', auth()->id())->findOrFail($id);
        return view('Dosen.pelaksanaan.detail', compact('proposal'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'uraian' => 'required',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // Hanya pemilik proposal yang boleh menambah catatan
        Proposal::where('user_id', auth()->id())->findOrFail($id);

        $path = $request->file('foto') ? $request->file('foto')->store('dokumentasi', 'local') : null;

        Pelaksanaan::create([
            'proposal_id' => $id,
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'uraian' => $request->uraian,
            'capaian' => $request->capaian,
            'kendala' => $request->kendala,
            'foto' => $path
        ]);

        return back()->with('success', 'Catatan kegiatan berhasil ditambahkan.');
    }

    // Ekspor PDF Logbook Kegiatan dalam format F4 (215x330mm)
    public function exportPdf($id)
    {
        $proposal = Proposal::with(['user', 'pelaksanaans' => function($q) {
            $q->orderBy('tanggal', 'asc');
        }])->findOrFail($id);

        if ($proposal->user_id !== auth()->id() && auth()->user()->role !== 'lppm') {
            abort(403, 'Anda tidak berhak mengunduh logbook proposal ini.');
        }

        // F4 Paper Size in pt: 215mm = 609.45pt, 330mm = 935.43pt
        return Pdf::loadView('Dosen.pelaksanaan.cetakLogbook', compact('proposal'))
            ->setPaper([0, 0, 609.45, 935.43], 'portrait')
            ->stream('Logbook-' . Str::slug($proposal->judul) . '-' . time() . '.pdf');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'uraian' => 'required',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $pelaksanaan = Pelaksanaan::findOrFail($id);
        $proposal = Proposal::findOrFail($pelaksanaan->proposal_id);

        if ($proposal->user_id !== auth()->id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $data = [
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'uraian' => $request->uraian,
            'capaian' => $request->capaian,
            'kendala' => $request->kendala,
        ];

        if ($request->hasFile('foto')) {
            if ($pelaksanaan->foto) {
                Storage::disk('local')->delete($pelaksanaan->foto);
            }
            $data['foto'] = $request->file('foto')->store('dokumentasi', 'local');
        }

        $pelaksanaan->update($data);

        return back()->with('success', 'Catatan kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        $proposal = Proposal::findOrFail($pelaksanaan->proposal_id);

        if ($proposal->user_id !== auth()->id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($pelaksanaan->foto) {
            Storage::disk('local')->delete($pelaksanaan->foto);
        }

        $pelaksanaan->delete();

        return back()->with('success', 'Catatan kegiatan berhasil dihapus.');
    }
}
