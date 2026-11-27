<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teknisi extends Model
{
    protected $table = 'teknisis';

    protected $fillable = ['user_id', 'nip', 'nama_teknisi', 'no_hp', 'alamat', 'spesialisasi'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalPerawatan::class, 'teknisi_id');
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'teknisi_id');
    }
}