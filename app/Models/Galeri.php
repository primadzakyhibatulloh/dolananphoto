<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';

    protected $fillable = [
        'pekerja_id',
        'kategori_foto_id',
        'judul',
        'deskripsi',
        'foto_path',
        'lokasi',
    ];

    /**
     * Relasi: Setiap foto di galeri milik satu Pekerja.
     */
    public function pekerja(): BelongsTo
    {
        // Foto terhubung ke Model Pekerja
        return $this->belongsTo(Pekerja::class);
    }

    /**
     * Relasi: Setiap foto terhubung ke satu Kategori Foto.
     */
    public function kategori(): BelongsTo
    {
        // Foto terhubung ke Model KategoriFoto melalui foreign key 'kategori_foto_id'
        return $this->belongsTo(KategoriFoto::class, 'kategori_foto_id');
    }
}