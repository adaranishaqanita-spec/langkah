<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'nama_karier',
        'bidang',
        'deskripsi',
        'skill',
    ];

    public function skillList(): array
    {
        return collect(explode(',', $this->skill))->map(fn ($item) => trim($item))->filter()->values()->all();
    }
}
