<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggaranLppm extends Model
{
    protected $table = 'anggaran_lppm';

    protected $fillable = [
        'tahun',
        'total_anggaran',
        'catatan',
        'is_active',
        'status',
        'created_by',
        'verified_by',
        'verified_at',
        'ratified_by',
        'ratified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'ratified_at' => 'datetime',
        'total_anggaran' => 'integer',
        'is_active' => 'boolean',
    ];

    // ── Relasi ──

    public function rincian(): HasMany
    {
        return $this->hasMany(AnggaranRincianLppm::class, 'anggaran_lppm_id')->orderBy('urutan');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function ratifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ratified_by');
    }

    // ── Accessor / Helper ──

    /**
     * Total dana yang sudah dialokasikan LPPM ke rincian-rincian.
     */
    public function getTotalAlokasiAttribute(): int
    {
        return $this->rincian->sum('jumlah_alokasi');
    }

    /**
     * Sisa dana yang belum dialokasikan ke rincian manapun.
     */
    public function getSisaAnggaranAttribute(): int
    {
        return $this->total_anggaran - $this->total_alokasi;
    }

    /**
     * Total realisasi/pemakaian dari semua rincian.
     */
    public function getTotalTerpakaiAttribute(): int
    {
        return $this->rincian->sum('jumlah_terpakai');
    }

    /**
     * Persentase penyerapan anggaran (realisasi / total_anggaran).
     */
    public function getPersen(): float
    {
        if ($this->total_anggaran == 0) return 0;
        return round(($this->total_terpakai / $this->total_anggaran) * 100, 1);
    }

    /**
     * Label status untuk tampilan badge.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'           => '<span class="badge badge-secondary">Draft</span>',
            'rincian_disusun' => '<span class="badge badge-info">Rincian Disusun LPPM</span>',
            'diverifikasi'    => '<span class="badge badge-warning">Diverifikasi Wadir II</span>',
            'disahkan'        => '<span class="badge badge-success">Disahkan Direktur</span>',
            default           => '<span class="badge badge-secondary">-</span>',
        };
    }
}
