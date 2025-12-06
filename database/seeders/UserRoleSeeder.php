<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pekerja;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun ADMIN (Role 3)
        User::create([
            'name' => 'Admin PhotoSoed',
            'email' => 'admin@photosoed.com',
            'password' => Hash::make('password123'),
            'role' => 3,
        ]);

        // 2. Akun PEKERJA FOTOGRAFER (Role 2)
        $fotografer = User::create([
            'name' => 'Budi Fotografer',
            'email' => 'budi@photosoed.com',
            'password' => Hash::make('password123'),
            'role' => 2,
        ]);

        // Detail Pekerja (Tanpa base_rate)
        Pekerja::create([
            'user_id' => $fotografer->id,
            'spesialisasi' => 'fotografer',
            'bio' => 'Fotografer profesional dengan pengalaman 5 tahun di bidang wedding.',
            'portofolio_link' => 'https://instagram.com/budifoto',
            'foto_profil' => null, // Default null, user bisa upload nanti
            // 'base_rate' => 750000, // ❌ DIHAPUS karena kolom sudah tidak ada
            'is_verified' => true, 
        ]);

        // 3. Akun PEKERJA MUA (Role 2)
        $mua = User::create([
            'name' => 'Siti Makeup',
            'email' => 'siti@photosoed.com',
            'password' => Hash::make('password123'),
            'role' => 2,
        ]);

        // Detail Pekerja (Tanpa base_rate)
        Pekerja::create([
            'user_id' => $mua->id,
            'spesialisasi' => 'makeup artist',
            'bio' => 'Makeup artist bersertifikat untuk acara wisuda dan prewedding.',
            'portofolio_link' => 'https://instagram.com/sitimakeup',
            'foto_profil' => null, 
            // 'base_rate' => 350000, // ❌ DIHAPUS
            'is_verified' => true,
        ]);

        // 4. Akun CUSTOMER BIASA (Role 1)
        User::create([
            'name' => 'Andi Customer',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 1,
        ]);
        
        // Customer 2
        User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 1,
        ]);
    }
}