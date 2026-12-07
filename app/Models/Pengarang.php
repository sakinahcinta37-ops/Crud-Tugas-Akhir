<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengarang extends Model
{
    protected $fillable = ['nama', 'alamat'];

    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}