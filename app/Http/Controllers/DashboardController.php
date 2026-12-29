<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Proposal;
use App\Models\AnggaranLppm;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;

        // --- Prodi base untuk Kaprodi ---
        $kaprodiBASEProdi = null;
        if ($role === 'kaprodi') {
            // Strip class suffix (" A", " B", "-A", "-B") to get base prodi name
            $kaprodiBASEProdi = trim(preg_replace('/[\s\-]+[A-Z]$/i', '', trim($user->prodi ?? '')));
        }

        // Hitung total dosen aktif (untuk kaprodi: hanya di prodi mereka)
        $dosenQuery = User::where('role', 'dosen')->where('is_active', true);
        if ($role === 'kaprodi' && $kaprodiBASEProdi) {
            $dosenQuery->where('prodi', 'LIKE', $kaprodiBASEProdi . '%');
        } elseif ($request->filled('prodi')) {
            $filterProdi = $request->prodi;
            // Match base prodi AND its classes (e.g. "Sistem Informasi A")
            $dosenQuery->where(function($q) use ($filterProdi) {
                $q->where('prodi', $filterProdi)
                  ->orWhere('prodi', 'LIKE', $filterProdi . ' _');
            });
        }

        // Buat daftar prodi yang sudah dinormalisasi (tanpa suffix kelas huruf tunggal)
        // Contoh: "Sistem Informasi A", "Sistem Informasi B" → cukup "Sistem Informasi"
        $rawProdis = User::distinct()->whereNotNull('prodi')->orderBy('prodi')->pluck('prodi');
        $prodiList = $rawProdis->map(function($prodi) {
            return trim(preg_replace('/[\s\-]+[A-Z]$/i', '', trim($prodi)));
        })->unique()->sort()->values();

        $data = [
            'total_dosen' => $dosenQuery->count(),
            'tahunList'   => Proposal::distinct()->whereNotNull('tahun')->pluck('tahun')->sort(),
            'prodiList'   => $prodiList,
            'kelasList'   => collect(),
            'kaprodiBASEProdi' => $kaprodiBASEProdi,
        ];

        // Statistik berdasarkan Role
        if ($role == 'dosen' || $role == 'mahasiswa') {
            $data['total_proposal'] = Proposal::where('user_id', $user->id)->count();
            $data['disetujui'] = Proposal::where('user_id', $user->id)->where('status', 'disetujui')->count();
            $data['sedang_review'] = Proposal::where('user_id', $user->id)->whereIn('status', ['pending', 'revisi'])->count();
            $data['laporan_akhir'] = Proposal::where('user_id', $user->id)->whereNotNull('file_laporan_akhir')->count();
        } elseif ($role == 'lppm') {
            // Apply filters to LPPM query
            $query = Proposal::query();
            if ($request->has('jenis') && $request->jenis != '') {
                $jenisVal = $request->jenis == 'penmas' ? 'pengabdian' : $request->jenis;
                $query->where('jenis', $jenisVal);
            }
            if ($request->has('tahun') && $request->tahun != '') {
                $query->where('tahun', $request->tahun);
            }
            if ($request->has('prodi') && $request->prodi != '') {
                $filterProdi = $request->prodi;
                $query->whereHas('user', function($q) use ($filterProdi) {
                    // Match exact prodi (e.g. "Sistem Informasi") or classes like "Sistem Informasi A"
                    $q->where('prodi', $filterProdi)
                      ->orWhere('prodi', 'LIKE', $filterProdi . ' _');
                });
            }

            $data['proposal_masuk'] = (clone $query)->where('status', 'pending')->count();
            $data['disetujui_lppm'] = (clone $query)->where('status', 'disetujui')->count();
            $data['menunggu_validasi'] = (clone $query)->where('status', 'pending')->count();
            $data['count_dikirim'] = (clone $query)->where('status', 'pending')->count();
            $data['count_disetujui'] = (clone $query)->where('status', 'disetujui')->count();
            $data['count_surat_tugas'] = (clone $query)->whereNotNull('nomor_surat_tugas')
                ->where(function($q) {
                    $q->whereNull('status_laporan')
                      ->orWhere('status_laporan', '!=', 'disetujui');
                })->count();
            $data['users_lppm'] = User::where('role', 'dosen')->get();
            $data['active_ketua_lppm_id'] = \App\Models\Setting::where('key', 'active_ketua_lppm_id')->value('value');

            // Data Anggaran LPPM
            $anggaranTahun = $request->tahun ?? date('Y');
            $anggaranLppm = AnggaranLppm::with('rincian')->where('tahun', $anggaranTahun)->first();
            if (!$anggaranLppm) {
                // Fallback: ambil anggaran terbaru
                $anggaranLppm = AnggaranLppm::with('rincian')->orderByDesc('tahun')->first();
            }
            $data['anggaran_lppm'] = $anggaranLppm;
        } elseif ($role == 'wadir_ii') {
            $data['menunggu_cair'] = Proposal::where('dana_pt', '>', 0)
                ->where('status', 'disetujui')
                ->whereIn('status_keuangan', ['pending', 'menunggu'])
                ->where('status_pencairan', '!=', 'selesai')
                ->count();
            $data['sudah_cair'] = Proposal::where('dana_pt', '>', 0)
                ->where('status_pencairan', 'selesai')
                ->count();
            $data['total_transaksi'] = Proposal::where('dana_pt', '>', 0)
                ->whereNotNull('status_pencairan')
                ->count();
            $data['total_anggaran_cair'] = Proposal::where('dana_pt', '>', 0)
                ->where('status_pencairan', 'selesai')
                ->sum('dana_pt');
            $data['menunggu_persetujuan_dana'] = Proposal::where('dana_pt', '>', 0)
                ->where('status', 'disetujui')
                ->whereIn('status_keuangan', ['pending', 'menunggu'])
                ->where('status_pencairan', '!=', 'selesai')
                ->sum('dana_pt');
            $data['proses_bulan_ini'] = Proposal::where('dana_pt', '>', 0)
                ->whereMonth('updated_at', date('m'))
                ->whereYear('updated_at', date('Y'))
                ->count();
            $data['antrean_keuangan'] = Proposal::with('user')->where('dana_pt', '>', 0)
                ->where('status', 'disetujui')
                ->whereIn('status_keuangan', ['pending', 'menunggu'])
                ->where('status_pencairan', '!=', 'selesai')
                ->latest()
                ->take(3)
                ->get();

            // Data Anggaran LPPM (bisa filter per tahun)
            $anggaranTahun = $request->anggaran_tahun ?? date('Y');
            $anggaranLppm = AnggaranLppm::with('rincian')->where('tahun', $anggaranTahun)->first();
            if (!$anggaranLppm && !$request->anggaran_tahun) {
                $anggaranLppm = AnggaranLppm::with('rincian')->orderByDesc('tahun')->first();
                if ($anggaranLppm) $anggaranTahun = $anggaranLppm->tahun;
            }
            $data['anggaran_lppm']      = $anggaranLppm;
            $data['anggaran_tahun']     = $anggaranTahun;
            $data['daftar_tahun_anggaran'] = AnggaranLppm::orderByDesc('tahun')->pluck('tahun');
        } elseif ($role == 'administrasi') {
            $data['antrean_surat'] = Proposal::where('status', 'disetujui')
                ->where(function ($q) {
                    $q->where('dana_pt', 0)
                        ->orWhere('status_keuangan', 'disetujui');
                })
                ->whereNull('nomor_surat_tugas')
                ->count();
            $data['surat_terbit'] = Proposal::where('status', 'disetujui')
                ->where(function ($q) {
                    $q->where('dana_pt', 0)
                        ->orWhere('status_keuangan', 'disetujui');
                })
                ->whereNotNull('nomor_surat_tugas')
                ->count();
            $data['total_pengajuan'] = Proposal::count();
            $data['total_user'] = User::count();
            $data['list_antrean'] = Proposal::with('user')
                ->where('status', 'disetujui')
                ->where(function ($q) {
                    $q->where('dana_pt', 0)
                        ->orWhere('status_keuangan', 'disetujui');
                })
                ->whereNull('nomor_surat_tugas')
                ->latest()
                ->take(5)
                ->get();
        } elseif (in_array($role, ['direktur', 'ppm', 'kaprodi'])) {
            // Statistik monitoring untuk Direktur, PPM & Kaprodi
            $proposalsQuery = Proposal::with('user');

            if ($role === 'kaprodi') {
                // ── Kaprodi: selalu terkunci ke prodi mereka ──
                //
                // Aturan:
                // - "Sistem Informasi A", "Sistem Informasi B" = KELAS (suffix 1 huruf abjad)
                // - "Sistem Informasi Akuntansi", "Sistem Informasi Bisnis" = PRODI BARU (bukan kelas)
                //
                // SQL LIKE '_' = wildcard tepat 1 karakter → hanya menangkap kelas A/B/C

                // Build daftar kelas: hanya prodi dengan suffix 1 huruf abjad
                $kelasList = User::whereNotNull('prodi')
                    ->where('prodi', 'LIKE', $kaprodiBASEProdi . ' _')
                    ->distinct()
                    ->orderBy('prodi')
                    ->pluck('prodi')
                    ->filter()
                    ->values();
                $data['kelasList'] = $kelasList;

                // Base constraint: prodi persis (Sistem Informasi) ATAU prodi + 1 huruf kelas (Sistem Informasi A/B/C)
                $proposalsQuery->whereHas('user', function ($q) use ($kaprodiBASEProdi) {
                    $q->where('prodi', $kaprodiBASEProdi)
                      ->orWhere('prodi', 'LIKE', $kaprodiBASEProdi . ' _');
                });

                // Sub-filter kelas jika dipilih (misal: hanya "Sistem Informasi A")
                if ($request->filled('kelas')) {
                    $proposalsQuery->whereHas('user', function ($q) use ($request) {
                        $q->where('prodi', $request->kelas);
                    });
                }

            } else {
                // ── Direktur & PPM: filter prodi bebas, mencakup semua kelasnya ──
                if ($request->filled('prodi')) {
                    $filterProdi = $request->prodi;
                    $proposalsQuery->whereHas('user', function ($q) use ($filterProdi) {
                        $q->where('prodi', $filterProdi)
                          ->orWhere('prodi', 'LIKE', $filterProdi . ' _');
                    });
                }
            }

            // Filter Jenis (semua role)
            if ($request->filled('jenis')) {
                $jenisVal = $request->jenis == 'penmas' ? 'pengabdian' : $request->jenis;
                $proposalsQuery->where('jenis', $jenisVal);
            }

            // Filter Tahun (semua role)
            if ($request->filled('tahun')) {
                $proposalsQuery->where('tahun', $request->tahun);
            }

            $proposals = $proposalsQuery->get();

            $data['stat_total']      = $proposals->count();
            $data['stat_penelitian'] = $proposals->where('jenis', 'penelitian')->count();
            $data['stat_pengabdian'] = $proposals->where('jenis', 'pengabdian')->count();
            $data['stat_disetujui']  = $proposals->where('status', 'disetujui')->count();
            $data['stat_ditolak']    = $proposals->where('status', 'ditolak')->count();
            $data['stat_pending']    = $proposals->whereIn('status', ['pending', 'revisi'])->count();
            $data['stat_ada_mou']    = $proposals->whereNotNull('file_mou')->where('file_mou', '!=', '')->count();
            $data['stat_berjalan']   = $proposals->where('status', 'disetujui')
                ->whereNotNull('nomor_surat_tugas')
                ->filter(fn($p) => $p->status_laporan !== 'disetujui')->count();
            $data['stat_selesai']    = $proposals->where('status_laporan', 'disetujui')->count();

            // 5 proposal terbaru
            $data['proposal_terbaru'] = (clone $proposalsQuery)->latest()->take(5)->get();
            $data['users_direktur']   = User::whereIn('role', ['direktur', 'dosen', 'lppm', 'kaprodi'])->get();
            $data['active_direktur_id'] = \App\Models\Setting::where('key', 'active_direktur_id')->value('value');
        }

        // Arahkan ke view berdasarkan role
        switch ($role) {
            case 'lppm':
                return view('dashboards.lppm', $data);
            case 'dosen':
                return view('dashboards.dosen', $data);
            case 'mahasiswa':
                return view('dashboards.mahasiswa', $data);
            case 'wadir_ii':
                return view('dashboards.wadir_ii', $data);
            case 'administrasi':
                return view('dashboards.administrasi', $data);
            case 'direktur':
            case 'ppm':
            case 'kaprodi':
                return view('dashboards.ppm_direktur', $data);
            default:
                return view('dashboard');
        }
    }

    public function setActiveDirektur(Request $request)
    {
        if (auth()->user()->role !== 'direktur') {
            abort(403);
        }

        $request->validate([
            'direktur_id' => 'required|exists:users,id'
        ]);

        \App\Models\Setting::updateOrCreate(
            ['key' => 'active_direktur_id'],
            ['value' => $request->direktur_id]
        );

        return redirect()->back()->with('success', 'Direktur aktif berhasil diperbarui.');
    }
}
