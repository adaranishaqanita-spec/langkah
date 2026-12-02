<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pkl extends Model
{
    protected $table = 'pkls';

    protected $fillable = [
        'nama_perusahaan',
        'posisi',
        'lokasi',
        'periode',
        'persyaratan',
        'deskripsi',
        'fasilitas',
        'kontak',
        'status',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(PklRegistration::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'tersedia';
    }

    public function requirementList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $this->persyaratan))->map(fn ($item) => trim($item))->filter()->values()->all();
    }
}
