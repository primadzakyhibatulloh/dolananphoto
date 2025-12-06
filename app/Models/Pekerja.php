<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pekerja extends Model
{
    use HasFactory;

    protected $table = 'pekerja';

    // ✅ PERUBAHAN: Disesuaikan dengan skema baru
    protected $fillable = [
        'user_id',
        'spesialisasi',
        'bio', // Digunakan untuk menyimpan 'pengalaman' dari form
        'portofolio_link',
        'foto_profil', // Kolom baru
        // 'base_rate', // ❌ DIHAPUS
        'is_verified',
    ];
    
    // Hidden attributes for security (optional, but good practice)
    protected $hidden = [
        'is_verified',
    ];

    /**
     * Pekerja terhubung ke satu akun User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pekerja menerima banyak feedback/rating.
     */
    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }
    
    // Relasi untuk melihat booking yang ditangani oleh Pekerja ini sebagai fotografer (Contoh)
    public function bookingsAsFotografer(): HasMany
    {
         return $this->hasMany(Booking::class, 'fotografer_id');
    }
}