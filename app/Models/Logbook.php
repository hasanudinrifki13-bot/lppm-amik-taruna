<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    /**
     * PENTING: Berdasarkan gambar phpMyAdmin Anda, nama tabelnya adalah 'pelaksanaans'.
     */
    protected $table = 'pelaksanaans';

    /**
     * Kolom yang dapat diisi sesuai dengan struktur tabel pelaksanaans di database Anda.
     */
    protected $fillable = [
        'user_id',
        'proposal_id',
        'tanggal',
        'jenis',           // Rutin, Tambahan, dll
        'uraian_kegiatan',
        'capaian',         // Contoh: 80%
        'dokumentasi',     // Path file gambar
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke Model User.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Model Proposal.
     * Ini SANGAT PENTING agar Anda bisa memanggil $logbook->proposal->jenis
     * untuk menggolongkan mana yang Penelitian dan mana yang Pengabdian.
     */
    public function proposal()
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }
}
