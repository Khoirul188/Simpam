<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesin extends Model
{
    protected $table = 'mesins';

    protected $fillable = [
        'kategori_id', 'kode_mesin', 'nama_mesin', 'merk', 'model',
        'lokasi', 'tanggal_operasional', 'kondisi',
    ];

    protected $casts = ['tanggal_operasional' => 'date'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalPerawatan::class, 'mesin_id');
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'mesin_id');
    }
}