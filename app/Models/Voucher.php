<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'vouchers';

    protected $fillable = [
        'code',
        'type', // fixed atau percent
        'value',
        'max_uses',
        'used_count',
        'min_purchase',
        'expiry_date',
        'is_active',
    ];

    /**
     * Tentukan tipe kolom agar Laravel memprosesnya sebagai tanggal/waktu.
     */
    protected $casts = [
        'expiry_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Atribut default.
     */
    protected $attributes = [
        'is_active' => true,
    ];

    // --- LOGIKA BANTUAN ---

    /**
     * Cek apakah voucher masih berlaku.
     */
    public function isValid(float $subtotal): bool
    {
        // 1. Cek status aktif
        if (!$this->is_active) {
            return false;
        }

        // 2. Cek masa berlaku
        if ($this->expiry_date && now()->greaterThan($this->expiry_date)) {
            return false;
        }

        // 3. Cek batas penggunaan
        if ($this->used_count >= $this->max_uses) {
            return false;
        }

        // 4. Cek minimal pembelian
        if ($subtotal < $this->min_purchase) {
            return false;
        }

        return true;
    }
}