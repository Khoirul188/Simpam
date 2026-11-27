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
    public static function kodeBerikutnya(): string
    {
        $terakhir = static::pluck('kode_mesin')
            ->map(fn ($k) => (int) substr($k, 1))
            ->max() ?? 0;

        return 'M' . str_pad($terakhir + 1, 3, '0', STR_PAD_LEFT);
    }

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