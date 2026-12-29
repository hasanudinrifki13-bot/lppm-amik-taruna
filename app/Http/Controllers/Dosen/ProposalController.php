<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ProposalController extends Controller
{
    public function index()
    {
        $proposals = Proposal::where('user_id', auth()->id())->latest()->get();
        return view('Dosen.proposal.riwayatPengajuan', compact('proposals'));
    }

    public function create()
    {
        $dosens = User::where('role', 'dosen')->where('id', '!=', auth()->id())->get();
        $mahasiswas = User::where('role', 'mahasiswa')->where('is_active', true)->get();

        return view('Dosen.proposal.pengajuan', compact('dosens', 'mahasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'           => 'required|string|max:255',
            'jenis'           => 'required|in:penelitian,pengabdian',
            'tahun'           => 'required|string',
            'jangka_waktu'    => 'required|integer',
            'dana_usulan'     => 'required|numeric',
            'gdrive_link'     => 'required|url',
            'no_kerjasama'    => 'nullable|string|max:100',
            'file_mou'        => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'asal_hibah.*'    => 'nullable|string',
            'nominal_hibah.*' => 'nullable|numeric',
            'detail_anggota'  => 'required|array|min:1',
            'detail_anggota.*.nama'  => 'required|string',
        ]);

        // --- HANDLE FILE MOU ---
        $fileMouPath = null;
        if ($request->hasFile('file_mou')) {
            $fileMouPath = $request->file('file_mou')->store('mou', 'local');
        }

        // --- LOGIKA DINAMIS HIBAH LUAR ---
        $detail_hibah = [];
        $total_hibah_hitung = 0;
        if ($request->has('asal_hibah')) {
            foreach ($request->asal_hibah as $key => $asal) {
                if (!empty($asal)) {
                    $nominal = $request->nominal_hibah[$key] ?? 0;
                    $detail_hibah[] = [
                        'asal' => $asal,
                        'nominal' => $nominal
                    ];
                    $total_hibah_hitung += $nominal;
                }
            }
        }

        // --- LOGIKA ANGGOTA DINAMIS ---
        $detail_anggota = [];
        foreach ($request->detail_anggota as $item) {
            if (!empty($item['nama'])) {
                $detail_anggota[] = [
                    'nama'  => $item['nama'],
                    'nidn'  => $item['nidn'] ?? '-',
                    'prodi' => $item['prodi'] ?? '-'
                ];
            }
        }

        // --- LOGIKA SUMBER DANA ---
        $sumber_dana_list = [];
        if (($request->dana_mandiri ?? 0) > 0) $sumber_dana_list[] = 'Mandiri';
        if ($total_hibah_hitung > 0) $sumber_dana_list[] = 'Hibah';
        if (($request->dana_pt ?? 0) > 0) $sumber_dana_list[] = 'PT';
        $sumber_dana = count($sumber_dana_list) > 0 ? implode(', ', $sumber_dana_list) : '-';

        Proposal::create([
            'user_id'          => auth()->id(),
            'judul'            => $request->judul,
            'no_kerjasama'     => $request->has_kerjasama ? $request->no_kerjasama : null,
            'file_mou'         => $fileMouPath,
            'jenis'            => $request->jenis,
            'tahun'            => $request->tahun,
            'jangka_waktu'     => $request->jangka_waktu,
            'sumber_dana'      => $sumber_dana,
            'dana_mandiri'     => $request->dana_mandiri ?? 0,
            'dana_hibah'       => $total_hibah_hitung,
            'detail_hibah'     => $detail_hibah,
            'dana_pt'          => $request->dana_pt ?? 0,
            'dana_usulan'      => $request->dana_usulan,
            'gdrive_link'      => $request->gdrive_link,
            'detail_anggota'   => $detail_anggota,
            'status'           => 'pending',
            'status_keuangan'  => 'pending',
            'status_pencairan' => 'menunggu',
        ]);

        return redirect()->route('proposal.index')->with('success', 'Proposal berhasil diajukan!');
    }

    public function edit($id)
    {
        $proposal = Proposal::where('user_id', auth()->id())
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'ditolak')
                    ->orWhere('status_keuangan', 'revisi')
                    ->orWhere('status', 'revisi');
            })
            ->findOrFail($id);

        $dosens = User::where('role', 'dosen')->where('id', '!=', auth()->id())->get();
        $mahasiswas = User::where('role', 'mahasiswa')->where('is_active', true)->get();

        return view('Dosen.proposal.edit', compact('proposal', 'dosens', 'mahasiswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'           => 'required|string|max:255',
            'jenis'           => 'required|in:penelitian,pengabdian',
            'tahun'           => 'required|string',
            'jangka_waktu'    => 'required|integer',
            'dana_usulan'     => 'required|numeric',
            'gdrive_link'     => 'required|url',
            'no_kerjasama'    => 'nullable|string|max:100',
            'file_mou'        => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'detail_anggota'  => 'required|array|min:1',
        ]);

        // --- HANDLE FILE MOU UPDATE ---
        $fileMouPath = null;
        if ($request->hasFile('file_mou')) {
            $fileMouPath = $request->file('file_mou')->store('mou', 'local');
        }

        $proposal = Proposal::where('user_id', auth()->id())->findOrFail($id);

        $detail_hibah = [];
        $total_hibah_hitung = 0;
        if ($request->has('asal_hibah')) {
            foreach ($request->asal_hibah as $key => $asal) {
                if (!empty($asal)) {
                    $nominal = $request->nominal_hibah[$key] ?? 0;
                    $detail_hibah[] = ['asal' => $asal, 'nominal' => $nominal];
                    $total_hibah_hitung += $nominal;
                }
            }
        }

        $detail_anggota = [];
        foreach ($request->detail_anggota as $item) {
            if (!empty($item['nama'])) {
                $detail_anggota[] = [
                    'nama'  => $item['nama'],
                    'nidn'  => $item['nidn'] ?? '-',
                    'prodi' => $item['prodi'] ?? '-'
                ];
            }
        }

        // Tentukan status setelah revisi
        $statusBaru = ($proposal->status == 'disetujui' && $proposal->status_keuangan == 'revisi')
            ? 'disetujui'
            : 'pending';

        // --- LOGIKA SUMBER DANA ---
        $sumber_dana_list = [];
        if (($request->dana_mandiri ?? 0) > 0) $sumber_dana_list[] = 'Mandiri';
        if ($total_hibah_hitung > 0) $sumber_dana_list[] = 'Hibah';
        if (($request->dana_pt ?? 0) > 0) $sumber_dana_list[] = 'PT';
        $sumber_dana = count($sumber_dana_list) > 0 ? implode(', ', $sumber_dana_list) : '-';

        $updateData = [
            'judul'            => $request->judul,
            'no_kerjasama'     => $request->has_kerjasama ? $request->no_kerjasama : null,
            'jenis'            => $request->jenis,
            'tahun'            => $request->tahun,
            'jangka_waktu'     => $request->jangka_waktu,
            'sumber_dana'      => $sumber_dana,
            'dana_mandiri'     => $request->dana_mandiri ?? 0,
            'dana_hibah'       => $total_hibah_hitung,
            'detail_hibah'     => $detail_hibah,
            'dana_pt'          => $request->dana_pt ?? 0,
            'dana_usulan'      => $request->dana_usulan,
            'gdrive_link'      => $request->gdrive_link,
            'detail_anggota'   => $detail_anggota,
            'status'           => $statusBaru,
            'status_keuangan'  => 'pending',
            'catatan'          => ($statusBaru == 'pending') ? null : $proposal->catatan,
            'catatan_keuangan' => null,
        ];

        // Update file_mou hanya jika ada file baru diunggah
        if ($fileMouPath) {
            $updateData['file_mou'] = $fileMouPath;
        } elseif (!$request->has_kerjasama) {
            // Jika kerjasama dinonaktifkan, hapus file MOU
            $updateData['file_mou'] = null;
        }

        $proposal->update($updateData);

        return redirect()->route('proposal.index')->with('success', 'Perbaikan proposal berhasil dikirim ulang!');
    }

    public function storeSuratTugas(Request $request, $id)
    {
        $request->validate([
            'nomor_surat_tugas'  => 'required',
            'nama_penandatangan' => 'required',
            'nidn_penandatangan' => 'required',
            'barcode_ttd'        => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $proposal = Proposal::findOrFail($id);
        $proposal->nomor_surat_tugas = $request->nomor_surat_tugas;
        $proposal->nama_penandatangan = $request->nama_penandatangan;
        $proposal->nidn_penandatangan = $request->nidn_penandatangan;

        if ($request->hasFile('barcode_ttd')) {
            if ($proposal->barcode_ttd && Storage::disk('local')->exists($proposal->barcode_ttd)) {
                Storage::disk('local')->delete($proposal->barcode_ttd);
            }
            $path = $request->file('barcode_ttd')->store('barcode_ttd', 'local');
            $proposal->barcode_ttd = $path;
        }

        $proposal->save();
        return redirect()->back()->with('success', 'Data Surat Tugas Berhasil Diperbarui!');
    }


    private function authorizeCetak(Proposal $proposal)
    {
        $user = auth()->user();
        $boleh = $proposal->user_id === $user->id
            || in_array($user->role, ['lppm', 'wadir_ii', 'direktur', 'ppm', 'kaprodi', 'administrasi']);
        if (!$boleh) {
            abort(403, 'Anda tidak berhak mencetak dokumen proposal ini.');
        }
    }

    public function cetakF1($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        $this->authorizeCetak($proposal);
        return Pdf::loadView('Dosen.proposal.cetakPengajuanF1', compact('proposal'))->stream('F1-' . time() . '.pdf');
    }

    public function cetakF2($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        $this->authorizeCetak($proposal);
        return Pdf::loadView('Dosen.proposal.cetakPengajuanF2', compact('proposal'))->stream('F2-' . time() . '.pdf');
    }

    public function cetakF3($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        $this->authorizeCetak($proposal);
        return Pdf::loadView('Dosen.proposal.cetakBebasPlagiat', compact('proposal'))->stream('F3-' . time() . '.pdf');
    }

    public function cetakBukti($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        $this->authorizeCetak($proposal);
        return Pdf::loadView('Dosen.proposal.cetakBukti', compact('proposal'))->stream('Bukti-Pengajuan-' . time() . '.pdf');
    }

    public function destroy($id)
    {
        $proposal = Proposal::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        if ($proposal->status_pencairan == 'selesai') {
            return redirect()->back()->with('error', 'Proposal tidak bisa dihapus karena dana sudah dicairkan.');
        }

        // Hapus file barcode jika ada
        if ($proposal->barcode_ttd) {
            Storage::disk('local')->delete($proposal->barcode_ttd);
        }

        $proposal->delete();
        return redirect()->route('proposal.index')->with('success', 'Pengajuan proposal berhasil dihapus.');
    }
}
