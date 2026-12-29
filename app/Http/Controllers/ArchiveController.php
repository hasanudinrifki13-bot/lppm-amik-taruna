<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proposal;

class ArchiveController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $query = Proposal::with('user')->orderBy('created_at', 'desc');
        
        if ($user->role === 'kaprodi') {
            $query->whereHas('user', function($q) use ($user) {
                $q->where('prodi', 'LIKE', '%' . $user->prodi . '%');
            });
        }
        
        $proposals = $query->get();

        // Statistik ringkasan untuk ditampilkan sebagai kartu info di atas tabel
        $stats = [
            'total'       => $proposals->count(),
            'disetujui'   => $proposals->where('status', 'disetujui')->count(),
            'ditolak'     => $proposals->where('status', 'ditolak')->count(),
            'pending'     => $proposals->whereIn('status', ['pending', 'revisi'])->count(),
            'ada_mou'     => $proposals->whereNotNull('file_mou')->where('file_mou', '!=', '')->count(),
            'penelitian'  => $proposals->where('jenis', 'penelitian')->count(),
            'pengabdian'  => $proposals->where('jenis', 'pengabdian')->count(),
        ];

        return view('archive.index', compact('proposals', 'stats'));
    }

    /**
     * Tampilkan file MOU di browser (stream PDF/gambar lokal)
     */
    public function viewMou($id)
    {
        $proposal = Proposal::findOrFail($id);

        if (!$proposal->file_mou || !file_exists(storage_path('app/' . $proposal->file_mou))) {
            abort(404, 'File MOU tidak ditemukan.');
        }

        $filePath = storage_path('app/' . $proposal->file_mou);
        $mimeType = mime_content_type($filePath);

        return response()->file($filePath, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
        ]);
    }
}
