<?php

namespace App\Http\Controllers;

use App\Models\Pelaksanaan;
use App\Models\Proposal;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    // Sajikan berkas privat hanya untuk pemilik proposal & role terkait
    public function lihat($path)
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        if (str_contains($path, '..')) {
            abort(404);
        }

        $proposal = Proposal::where('file_mou', $path)
            ->orWhere('file_laporan_akhir', $path)
            ->orWhere('barcode_ttd', $path)
            ->first();

        if (!$proposal) {
            $log = Pelaksanaan::where('foto', $path)->first();
            $proposal = $log ? Proposal::find($log->proposal_id) : null;
        }

        if (!$proposal) {
            abort(404);
        }

        $user = auth()->user();
        $boleh = $proposal->user_id === $user->id
            || in_array($user->role, ['lppm', 'wadir_ii', 'direktur', 'ppm', 'kaprodi', 'administrasi']);
        if (!$boleh) {
            abort(403, 'Anda tidak berhak mengakses berkas ini.');
        }

        if (!Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->response($path);
    }
}
