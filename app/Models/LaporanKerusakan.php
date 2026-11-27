<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LaporanKerusakan extends Model
{
    protected $table = 'laporan_kerusakans';

    protected $fillable = [
        'mesin_id', 'pelapor_id', 'teknisi_id', 'tanggal_kerusakan',
        'tingkat_kerusakan', 'deskripsi_kerusakan', 'status',
    ];

    protected $casts = ['tanggal_kerusakan' => 'date'];

    /** Admin melihat semua; teknisi melihat laporan buatannya atau yang ditugaskan kepadanya. */
    public function scopeUntukPengguna($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('pelapor_id', $user->id);

            if ($user->teknisiId()) {
                $q->orWhere('teknisi_id', $user->teknisiId());
            }
        });
    }

    public function bolehDilihat(User $user): bool
    {
        return $user->isAdmin()
            || (int) $this->pelapor_id === (int) $user->id
            || $user->bolehKerjakan($this->teknisi_id);
    }

    public function mesin(): BelongsTo
    {
        return $this->belongsTo(Mesin::class, 'mesin_id');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'teknisi_id');
    }

    public function riwayat(): HasOne
    {
        return $this->hasOne(RiwayatPerbaikan::class, 'laporan_kerusakan_id');
    }
}