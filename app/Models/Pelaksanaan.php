<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelaksanaan extends Model
{
    use HasFactory;

    protected $table = 'pelaksanaans'; // Pastikan nama tabel sesuai

    protected $fillable = [
        'proposal_id',
        'tanggal',
        'jenis',
        'uraian',
        'capaian',
        'kendala',
        'foto',
        'komentar_lppm',
        'komentar_thread',
    ];

    /**
     * Casting kolom JSON menjadi array otomatis
     */
    protected $casts = [
        'komentar_thread' => 'array',
    ];

    /**
     * Append komentar baru ke thread logbook tanpa menimpa yang lama.
     *
     * @param string $pengirim  Nama pengirim: 'LPPM', 'Dosen', dll.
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

    // Relasi ke tabel Proposal
    public function proposal()
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }

    // Untuk mendapatkan User, kita mengaksesnya melalui Proposal
    public function user()
    {
        // Relasi ini "meminjam" relasi user yang ada di model Proposal
        return $this->proposal->user();
    }
}
