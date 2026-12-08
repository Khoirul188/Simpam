<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPerawatan extends Model
{
    protected $table = 'jadwal_perawatans';

    protected $fillable = [
        'mesin_id', 'teknisi_id', 'user_id', 'tanggal_perawatan', 'waktu_mulai', 'waktu_selesai',
        'jenis_perawatan', 'deskripsi', 'status',
    ];

    protected $casts = ['tanggal_perawatan' => 'date'];
    /** Contoh hasil: "08:00 - 10:00" */
    public function getRentangWaktuAttribute(): string
    {
        if (! $this->waktu_mulai || ! $this->waktu_selesai) {
            return '-';
        }

        return substr($this->waktu_mulai, 0, 5) . ' - ' . substr($this->waktu_selesai, 0, 5);
    }
    /** Admin melihat semua; teknisi hanya jadwal yang ditugaskan kepadanya. */
    public function scopeUntukPengguna($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('teknisi_id', $user->teknisiId() ?? 0);
    }

    public function mesin(): BelongsTo
    {
        return $this->belongsTo(Mesin::class, 'mesin_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'teknisi_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}