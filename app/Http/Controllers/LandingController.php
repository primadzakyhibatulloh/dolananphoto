<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;

class LandingController extends Controller
{
    /**
     * Menampilkan Landing Page dengan data Layanan.
     */
    public function index()
    {
        // 🚨 Ganti ini dengan data dari database Anda jika sudah diisi Layanan::all();
        $layanan = [
            // Data dummy (Contoh)
            ['title' => 'Pre-Wedding', 'desc' => 'Abadikan kisah cinta Anda.'],
            ['title' => 'Pernikahan', 'desc' => 'Dokumentasi momen sakral.'],
            ['title' => 'Foto Keluarga', 'desc' => 'Kenangan hangat.'],
            ['title' => 'Foto Produk', 'desc' => 'Visual produk menarik.'],
            ['title' => 'Makeup Artist', 'desc' => 'Riasan wajah sempurna.'],
            ['title' => 'Maternity Shoot', 'desc' => 'Potret kehamilan artistik.'],
            ['title' => 'Drone Photo', 'desc' => 'Sudut pandang udara.'],
            ['title' => 'Video Clip Acara', 'desc' => 'Rangkuman acara.'],
            ['title' => 'Wisuda', 'desc' => 'Rayakan kelulusan.'],
            ['title' => 'Pasfoto', 'desc' => 'Kebutuhan dokumen resmi.'],
        ];

        return view('landing.index', compact('layanan'));
    }
}