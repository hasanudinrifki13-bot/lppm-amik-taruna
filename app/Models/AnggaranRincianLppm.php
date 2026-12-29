<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggaranRincianLppm extends Model
{
    protected $table = 'anggaran_rincian_lppm';

    protected $fillable = [
        'anggaran_lppm_id',
        'nama_rincian',
        'jumlah_alokasi',
        'jumlah_terpakai',
        'keterangan',
        'urutan',
    ];

    protected $casts = [
        'jumlah_alokasi'  => 'integer',
        'jumlah_terpakai' => 'integer',
    ];

    // ── Relasi ──

    public function anggaranLppm(): BelongsTo
    {
        return $this->belongsTo(AnggaranLppm::class, 'anggaran_lppm_id');
    }

    // ── Accessor / Helper ──

    /**
     * Persentase pemakaian dari alokasi rincian ini.
     */
    public function getPersenTerpakaiAttribute(): float
    {
        if ($this->jumlah_alokasi == 0) return 0;
        return round(($this->jumlah_terpakai / $this->jumlah_alokasi) * 100, 1);
    }

    /**
     * Sisa alokasi untuk rincian ini.
     */
    public function getSisaAttribute(): int
    {
        return $this->jumlah_alokasi - $this->jumlah_terpakai;
    }
}
