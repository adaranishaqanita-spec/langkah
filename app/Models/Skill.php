<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    protected $fillable = [
        'user_id',
        'nama_skill',
        'level',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function levelLabel(): string
    {
        return match (true) {
            $this->level >= 5 => 'Mahir',
            $this->level === 4 => 'Terampil',
            $this->level === 3 => 'Menengah',
            $this->level === 2 => 'Dasar',
            default => 'Pemula',
        };
    }
}
