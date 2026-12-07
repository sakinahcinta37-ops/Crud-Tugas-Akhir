<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    protected $fillable = ['pengarang_id', 'judul'];

    public function pengarang(): BelongsTo
    {
        return $this->belongsTo(Pengarang::class);
    }
}