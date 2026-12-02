<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'teknologi',
        'tahun',
        'gambar',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->gambar ? asset('storage/'.$this->gambar) : null
        );
    }
}
