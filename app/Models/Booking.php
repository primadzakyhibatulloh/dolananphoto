<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'layanan_id',
        'fotografer_id',
        'mua_id',
        'tanggal_waktu_mulai',
        'tanggal_waktu_akhir',
        'catatan',
        'status',
        'total_harga',
        
        // --- TAMBAHKAN INI ---
        'voucher_code',     // Supaya kode voucher tersimpan
        'discount_amount',  // Supaya nominal diskon tersimpan
    ];

    protected $casts = [
        'tanggal_waktu_mulai' => 'datetime',
        'tanggal_waktu_akhir' => 'datetime',
    ];

    // ... relations tetap sama ...
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function fotografer(): BelongsTo
    {
        return $this->belongsTo(Pekerja::class, 'fotografer_id');
    }

    public function mua(): BelongsTo
    {
        return $this->belongsTo(Pekerja::class, 'mua_id');
    }
    
    public function payment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }
}