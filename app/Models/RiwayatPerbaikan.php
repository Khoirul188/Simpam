<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPerbaikan extends Model
{
    protected $table = 'riwayat_perbaikans';

    protected $fillable = [
        'laporan_kerusakan_id', 'tanggal_perbaikan', 'tindakan_perbaikan',
        'hasil_perbaikan', 'biaya_perbaikan', 'catatan',
    ];

    protected $casts = [
        'tanggal_perbaikan' => 'date',
        'biaya_perbaikan' => 'decimal:2',
    ];

    /** Admin melihat semua; teknisi hanya riwayat dari laporan yang ditugaskan kepadanya. */
    public function scopeUntukPengguna($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->whereHas('laporan', function ($q) use ($user) {
            $q->where('teknisi_id', $user->teknisiId() ?? 0);
        });
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanKerusakan::class, 'laporan_kerusakan_id');
    }
}