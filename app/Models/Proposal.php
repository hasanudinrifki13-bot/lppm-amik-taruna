<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'no_kerjasama',
        'file_mou',
        'jenis',
        'tahun',
        'jangka_waktu',
        'dana_usulan',
        'sumber_dana',
        'dana_mandiri',
        'dana_hibah',
        'detail_hibah',
        'dana_pt',
        'dana_disetujui',
        'gdrive_link', // Menggunakan gdrive_link sesuai database Anda
        'status',
        'catatan',
        'status_keuangan',
        'catatan_keuangan',
        'catatan_direktur',
        'status_pencairan',
        'status_surat_tugas',
        'nomor_surat_tugas',

        // FIELD ANGGOTA DINAMIS (JSON)
        'detail_anggota',

        // FIELD PENANDATANGAN
        'nama_penandatangan',
        'nidn_penandatangan',
        'barcode_ttd',

        // FIELD SURAT TUGAS
        'tanggal_pelaksanaan_tugas',
        'tempat_pelaksanaan_tugas',

        // FIELD LAPORAN AKHIR
        'file_laporan_akhir',
        'status_laporan',
        'catatan_laporan',
        'kakak_tangguh_data',

        // THREAD KOMENTAR BERBALAS (JSON)
        'komentar_thread',

        // SUMBER ALOKASI ANGGARAN LPPM
        'anggaran_rincian_id',
    ];

    /**
     * Casting kolom agar otomatis menjadi array/object saat diakses di Laravel
     */
    protected $casts = [
        'detail_hibah'     => 'array',
        'detail_anggota'   => 'array',
        'komentar_thread'  => 'array',
        'kakak_tangguh_data' => 'array',
    ];

    /**
     * Append komentar baru ke thread tanpa menimpa yang lama.
     *
     * @param string $pengirim  Nama role pengirim: 'LPPM', 'Wadir II', 'Direktur'
     * @param string $pesan     Isi komentar
     */
    public function appendKomentarThread(string $pengirim, string $pesan): void
    {
        $thread = $this->komentar_thread ?? [];
        $thread[] = [
            'pengirim' => $pengirim,
            'pesan'    => $pesan,
            'waktu'    => now()->format('Y-m-d H:i:s'),
        ];
        $this->update(['komentar_thread' => $thread]);
    }

    /**
     * Relasi ke User (Dosen pengaju)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke rincian anggaran LPPM yang menjadi sumber pendanaan
     */
    public function anggaranRincian()
    {
        return $this->belongsTo(\App\Models\AnggaranRincianLppm::class, 'anggaran_rincian_id');
    }

    /**
     * Relasi ke tabel Pelaksanaan
     */
    public function pelaksanaans()
    {
        return $this->hasMany(Pelaksanaan::class);
    }

    /**
     * Helper Badge Status Proposal
     */
    public function getStatusLabelAttribute()
    {
        $status = $this->status ?? 'pending';
        return match($status) {
            'disetujui' => '<span class="badge badge-success">Disetujui</span>',
            'ditolak'   => '<span class="badge badge-danger">Ditolak</span>',
            'revisi'    => '<span class="badge badge-warning">Revisi</span>',
            default     => '<span class="badge badge-info">Pending</span>',
        };
    }

    /**
     * Helper Badge Status Keuangan
     */
    public function getStatusKeuanganLabelAttribute()
    {
        $status = $this->status_keuangan ?? 'pending';
        return match($status) {
            'disahkan'                => '<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Disahkan Direktur</span>',
            'menunggu_direktur'       => '<span class="badge badge-info"><i class="fas fa-user-tie mr-1"></i>Menunggu Pengesahan Direktur</span>',
            'relokasi_disetujui_lppm' => '<span class="badge badge-primary"><i class="fas fa-sync mr-1"></i>Relokasi – Menunggu Direktur</span>',
            'pengajuan_relokasi'      => '<span class="badge badge-warning"><i class="fas fa-exclamation-circle mr-1"></i>Permintaan Relokasi dari LPPM</span>',
            'relokasi'                => '<span class="badge badge-warning"><i class="fas fa-random mr-1"></i>Relokasi – Menunggu Konfirmasi LPPM</span>',
            'revisi'                  => '<span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Ditolak (Tidak Cukup)</span>',
            default                   => '<span class="badge badge-secondary">Menunggu Verifikasi Wadir II</span>',
        };
    }

    /**
     * Helper Badge Status Keseluruhan Terstandarisasi
     */
    public function getOverallStatusBadgeAttribute()
    {
        if ($this->status == 'pending') {
            return '<div class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Menunggu LPPM</div>';
        } elseif ($this->status == 'ditolak') {
            return '<div class="badge badge-danger"><i class="fas fa-times mr-1"></i>Ditolak LPPM</div>';
        } elseif ($this->status == 'disetujui') {
            
            // Jika ada Dana PT, WAJIB melalui Wadir II → LPPM → Direktur
            if ($this->sumber_dana == 'Dana PT' || $this->dana_pt > 0) {
                if (in_array($this->status_keuangan, ['pending', 'menunggu'])) {
                    return '<div class="badge badge-info shadow-sm"><i class="fas fa-spinner fa-spin mr-1"></i>Menunggu Verifikasi Wadir II</div>';
                } elseif ($this->status_keuangan == 'revisi') {
                    return '<div class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Ditolak – Dana Tidak Cukup</div>';
                } elseif ($this->status_keuangan == 'relokasi') {
                    return '<div class="badge badge-warning"><i class="fas fa-random mr-1"></i>Relokasi – Menunggu Konfirmasi LPPM</div>';
                } elseif ($this->status_keuangan == 'relokasi_disetujui_lppm') {
                    return '<div class="badge badge-primary"><i class="fas fa-user-tie mr-1"></i>Relokasi – Menunggu Pengesahan Direktur</div>';
                } elseif ($this->status_keuangan == 'menunggu_direktur') {
                    return '<div class="badge badge-info"><i class="fas fa-user-tie mr-1"></i>Menunggu Pengesahan Direktur</div>';
                } elseif ($this->status_keuangan == 'disahkan') {
                    // Sudah disahkan Direktur, lanjut ke Surat Tugas
                }
            }

            // Jika sampai di sini, artinya sudah clear dari LPPM (dan Wadir II jika pakai Dana PT)
            // Lanjut ke pengecekan Surat Tugas dari Administrasi
            if (is_null($this->nomor_surat_tugas)) {
                return '<div class="badge badge-secondary shadow-sm" style="background-color: #6c757d;"><i class="fas fa-file-signature mr-1"></i>Menunggu Administrasi (Surat Tugas)</div>';
            }

            // Surat Tugas sudah ada, cek laporan akhir
            if ($this->status_laporan == 'disetujui') {
                return '<div class="badge badge-success" style="background-color: #198754; color: white;"><i class="fas fa-check-circle mr-1"></i>Selesai</div>';
            } elseif ($this->status_laporan == 'revisi') {
                return '<div class="badge badge-warning"><i class="fas fa-exclamation mr-1"></i>Revisi Laporan</div>';
            } elseif ($this->status_laporan == 'diproses') {
                return '<div class="badge badge-info"><i class="fas fa-file-alt mr-1"></i>Cek Laporan</div>';
            } else {
                return '<div class="badge badge-primary"><i class="fas fa-running mr-1"></i>Pelaksanaan (Logbook Aktif)</div>';
            }
        }
        
        return '<div class="badge badge-secondary">Tidak Diketahui</div>';
    }
}

