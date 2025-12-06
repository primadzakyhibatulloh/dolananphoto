<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Voucher;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Voucher Diskon Persen (10%)
        Voucher::create([
            'code' => 'WELCOME10',
            'type' => 'percent',
            'value' => 10, // 10%
            'max_uses' => 100,
            'min_purchase' => 0,
            'expiry_date' => now()->addMonths(3), // Berlaku 3 bulan
            'is_active' => true,
        ]);

        // 2. Voucher Potongan Harga Tetap (Rp 50.000)
        Voucher::create([
            'code' => 'HEMAT50K',
            'type' => 'fixed',
            'value' => 50000, // Rp 50.000
            'max_uses' => 50,
            'min_purchase' => 200000, // Minimal belanja 200rb
            'expiry_date' => now()->addMonth(1),
            'is_active' => true,
        ]);

        // 3. Voucher Spesial Wedding (Diskon Besar)
        Voucher::create([
            'code' => 'WEDDINGDEAL',
            'type' => 'percent',
            'value' => 20, // 20%
            'max_uses' => 10,
            'min_purchase' => 2000000, // Minimal belanja 2jt
            'expiry_date' => now()->addWeeks(2),
            'is_active' => true,
        ]);

        // 4. Voucher Kadaluarsa (Untuk Test Validasi Error)
        Voucher::create([
            'code' => 'EXPIREDCODE',
            'type' => 'fixed',
            'value' => 100000,
            'max_uses' => 10,
            'min_purchase' => 0,
            'expiry_date' => now()->subDays(1), // Sudah lewat kemarin
            'is_active' => true,
        ]);
        
        // 5. Voucher Non-Aktif (Untuk Test Validasi Error)
        Voucher::create([
            'code' => 'INACTIVE',
            'type' => 'fixed',
            'value' => 10000,
            'max_uses' => 10,
            'min_purchase' => 0,
            'is_active' => false,
        ]);
    }
}