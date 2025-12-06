<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';
    
    // ✅ PERUBAHAN: Disesuaikan dengan skema baru
    protected $fillable = [
        'nama_layanan', // Nama kolom baru
        'deskripsi',
        'harga_dasar',
        'ikon_fontawesome', // Kolom baru pengganti thumbnail_path
    ];

    // Digunakan untuk kompatibilitas di view lama jika masih memanggil $layanan->nama
    protected $appends = ['nama']; 

    /**
     * Layanan memiliki banyak Booking.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
    
    // Accessor untuk kompatibilitas nama (jika view lama memanggil $layanan->nama)
    public function getNamaAttribute()
    {
        return $this->nama_layanan;
    }
}