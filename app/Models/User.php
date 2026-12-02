<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'sekolah',
        'kelas',
        'nisn',
        'no_telepon',
        'tahun_masuk',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    public function profile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderByDesc('level');
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class)->latest();
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(PklRegistration::class)->latest('tanggal_daftar');
    }

    public function majors(): BelongsToMany
    {
        return $this->belongsToMany(Major::class)->withPivot('is_primary')->withTimestamps();
    }

    public function primaryMajor(): ?Major
    {
        return $this->majors->firstWhere('pivot.is_primary', true) ?? $this->majors->first();
    }

    /**
     * Persentase kelengkapan profil untuk progress dashboard.
     */
    public function completion(): int
    {
        $checks = [
            filled($this->name),
            filled($this->sekolah),
            filled($this->kelas),
            filled($this->profile?->minat),
            filled($this->profile?->keahlian),
            filled($this->profile?->tujuan_karier),
            $this->skills->isNotEmpty(),
            $this->portfolios->isNotEmpty(),
            $this->majors->isNotEmpty(),
        ];

        return (int) round(collect($checks)->filter()->count() / count($checks) * 100);
    }
}
