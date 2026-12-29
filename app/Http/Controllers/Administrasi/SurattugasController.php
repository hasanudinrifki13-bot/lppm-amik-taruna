<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proposal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SurattugasController extends Controller
{
    /**
     * Menampilkan daftar antrean surat tugas
     */
    public function index()
    {
        $antrean = Proposal::with('user')
            ->where('status', 'disetujui')
            ->where(function ($q) {
                $q->where('dana_pt', 0)
                    ->orWhere('status_keuangan', 'disahkan');
            })
            ->whereNull('nomor_surat_tugas')
            ->latest()
            ->get();

        $ketuaLppm = \App\Models\User::getKetuaLppm();

        return view('administrasi.index', compact('antrean', 'ketuaLppm'));
    }

    public function riwayat()
    {
        $riwayat = Proposal::with('user')
            ->where('status', 'disetujui')
            ->where(function ($q) {
                $q->where('dana_pt', 0)
                    ->orWhere('status_keuangan', 'disahkan');
            })
            ->whereNotNull('nomor_surat_tugas')
            ->latest()
            ->get();

        $ketuaLppm = \App\Models\User::getKetuaLppm();

        return view('administrasi.riwayat', compact('riwayat', 'ketuaLppm'));
    }

    /**
     * Fungsi Store & Update (Tanpa Unggah Gambar)
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'nomor_surat_tugas'  => 'required',
            'nama_penandatangan' => 'required',
            'nidn_penandatangan' => 'required',
            'tanggal_pelaksanaan_tugas' => 'required',
            'tempat_pelaksanaan_tugas' => 'required',
        ]);

        $proposal = Proposal::findOrFail($id);

        // LOGIKA BARCODE: Jika belum punya kode unik, buatkan otomatis
        $uniqueCode = $proposal->barcode_ttd;
        if (!$uniqueCode) {
            $uniqueCode = 'ST-' . date('Y') . '-' . strtoupper(Str::random(10));
        }

        $proposal->update([
            'nomor_surat_tugas'  => $request->nomor_surat_tugas,
            'nama_penandatangan' => $request->nama_penandatangan,
            'nidn_penandatangan' => $request->nidn_penandatangan,
            'tanggal_pelaksanaan_tugas' => $request->tanggal_pelaksanaan_tugas,
            'tempat_pelaksanaan_tugas' => $request->tempat_pelaksanaan_tugas,
            'barcode_ttd'        => $uniqueCode,
            'status_surat_tugas' => 'selesai',
        ]);

        try {
            // Kirim notifikasi email ke dosen pengusul
            \Illuminate\Support\Facades\Mail::to($proposal->user->email)->send(new \App\Mail\SuratTugasMail($proposal));
        } catch (\Exception $e) {
            // Log error tapi jangan ganggu flow aplikasi
            \Illuminate\Support\Facades\Log::error('Gagal mengirim email notifikasi Surat Tugas: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Data Surat Tugas berhasil disimpan dan notifikasi email telah dikirim.');
    }

    /**
     * Cetak Surat Tugas ke PDF dengan QR Code Otomatis
     */
    public function cetakSurat($id)
{
    $proposal = Proposal::with('user')->findOrFail($id);

    $urlVerifikasi = route('surat.verify', $proposal->barcode_ttd);

    // FORMAT SVG: Tidak butuh Imagick, lebih ringan, dan tetap tajam
    // Kita generate SVG lalu di-encode ke Base64 agar bisa dibaca DomPDF
    $qrCodeSvg = QrCode::format('svg')
                    ->size(150)
                    ->margin(1)
                    ->generate($urlVerifikasi);

    $qrCodeBase64 = base64_encode($qrCodeSvg);

    // Cari Ketua LPPM yang menjabat saat ini (berdasarkan role = 'lppm')
    $ketuaLppm = \App\Models\User::getKetuaLppm();

    $data = [
        'proposal'    => $proposal,
        // Gunakan mime type image/svg+xml
        'barcode'     => 'data:image/svg+xml;base64,' . $qrCodeBase64,
        'nama_ttd'    => $ketuaLppm ? $ketuaLppm->name : ($proposal->nama_penandatangan ?? '-'),
        'nidn_ttd'    => $ketuaLppm ? $ketuaLppm->nidn : ($proposal->nidn_penandatangan ?? '-'),
        'nomor_surat' => $proposal->nomor_surat_tugas,
    ];

    $namaFileRaw = $proposal->nomor_surat_tugas ?? 'Surat_Tugas_' . $proposal->id;
    $namaFileClean = str_replace(['/', '\\'], '-', $namaFileRaw);

    $pdf = Pdf::loadView('administrasi.cetak', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
                'defaultFont'          => 'serif'
            ]);

    return $pdf->stream($namaFileClean . '.pdf');
}

    /**
     * Menampilkan Halaman Verifikasi Publik (Hasil Scan QR)
     */
    public function verifikasiPublik($code)
    {
        // Mencari proposal berdasarkan kode unik di kolom barcode_ttd
        $proposal = Proposal::with(['user'])
                    ->where('barcode_ttd', $code)
                    ->firstOrFail();

        // Mengarahkan ke view hasil verifikasi (Buat file: resources/views/administrasi/verifikasi_qr.blade.php)
        return view('administrasi.verifikasi_qr', compact('proposal'));
    }
}
