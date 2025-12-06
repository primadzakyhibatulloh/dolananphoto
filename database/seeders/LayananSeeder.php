<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $layanan = [
            [
                'nama_layanan' => 'Pre-Wedding Cinematic',
                'deskripsi' => 'Sesi foto pre-wedding outdoor/indoor dengan konsep sinematik. Durasi 4-6 jam, 2 lokasi, edit tone premium.',
                'harga_dasar' => 2500000,
                'ikon_fontawesome' => 'fa fa-heart', // ✅ Format Lengkap
            ],
            [
                'nama_layanan' => 'Wedding Documentation',
                'deskripsi' => 'Dokumentasi acara pernikahan lengkap (Akad & Resepsi). Termasuk album kolase dan semua file foto.',
                'harga_dasar' => 5000000,
                'ikon_fontawesome' => 'fa fa-diamond', // 'ring' tidak ada di FA 4.7, pakai 'diamond'
            ],
            [
                'nama_layanan' => 'Graduation / Wisuda',
                'deskripsi' => 'Foto wisuda perorangan atau keluarga inti. Latar belakang studio atau outdoor kampus.',
                'harga_dasar' => 750000,
                'ikon_fontawesome' => 'fa fa-graduation-cap',
            ],
            [
                'nama_layanan' => 'Family Portrait',
                'deskripsi' => 'Foto keluarga di studio dengan pencahayaan profesional. Maksimal 10 anggota keluarga.',
                'harga_dasar' => 1200000,
                'ikon_fontawesome' => 'fa fa-users', // Pakai users agar lebih relevan untuk keluarga
            ],
            [
                'nama_layanan' => 'Product Photography',
                'deskripsi' => 'Foto produk katalog atau kreatif untuk UMKM dan bisnis online. Harga per 10 produk.',
                'harga_dasar' => 500000,
                'ikon_fontawesome' => 'fa fa-camera',
            ],
            [
                'nama_layanan' => 'Pasfoto & Dokumen',
                'deskripsi' => 'Layanan foto formal untuk KTP, Ijazah, atau Visa. Termasuk cetak dan softfile.',
                'harga_dasar' => 50000,
                'ikon_fontawesome' => 'fa fa-id-card',
            ],
        ];

        foreach ($layanan as $data) {
            Layanan::create($data);
        }
    }
}