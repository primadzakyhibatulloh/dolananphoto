<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriFoto extends Model
{
    use HasFactory;

    protected $table = 'kategori_foto';

    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi: Satu kategori bisa memiliki banyak foto di Galeri.
     */
    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class, 'kategori_foto_id');
    }
}