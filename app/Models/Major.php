<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Major extends Model
{
    protected $fillable = [
        'nama_jurusan',
        'slug',
        'bidang',
        'deskripsi',
        'skill',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('is_primary')->withTimestamps();
    }

    public function getSkillListAttribute(): array
    {
        return collect(explode(',', $this->skill))->map(fn ($item) => trim($item))->filter()->values()->all();
    }
}
