<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** ID profil teknisi milik akun ini (null jika tidak punya). */
    public function teknisiId(): ?int
    {
        return $this->teknisi ? (int) $this->teknisi->id : null;
    }

    /** Admin boleh semuanya; teknisi hanya untuk data yang ditugaskan kepadanya. */
    public function bolehKerjakan(?int $teknisiId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $saya = $this->teknisiId();

        return $saya !== null && $teknisiId !== null && $saya === (int) $teknisiId;
    }

    public function teknisi(): HasOne
    {
        return $this->hasOne(Teknisi::class);
    }

    public function jadwalDibuat(): HasMany
    {
        return $this->hasMany(JadwalPerawatan::class, 'user_id');
    }

    public function laporanDilaporkan(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'pelapor_id');
    }
}