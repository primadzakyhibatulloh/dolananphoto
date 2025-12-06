<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Pekerja;

class PekerjaRegisterController extends Controller
{
    /**
     * Menampilkan form pendaftaran menjadi Pekerja.
     */
    public function showForm()
    {
        // Jika user sudah menjadi Pekerja, tolak akses
        if (Auth::user()->role == 2) {
            return redirect()->route('customer.profile.index')->with('warning', 'Anda sudah terdaftar sebagai pekerja.');
        }
        
        // Memanggil view form pendaftaran
        return view('customer.pelamar.register');
    }

    /**
     * Memproses pendaftaran menjadi Pekerja.
     */
    public function store(Request $request)
    {
        // Cek validasi role lagi untuk keamanan (Pekerja tidak boleh mendaftar lagi)
        if (Auth::user()->role == 2) {
            return redirect()->route('customer.profile.index')->with('warning', 'Anda sudah terdaftar sebagai pekerja.');
        }

        $request->validate([
            // Validasi input form
            'spesialisasi' => ['required', Rule::in(['fotografer', 'makeup artist'])],
            'pengalaman' => 'required|string|max:1000',
            // Validasi file foto (sesuai migrasi dan view)
            'foto_profil' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);
        
        DB::transaction(function () use ($request) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            // 1. Proses Upload Foto Profil
            $fotoPath = null;
            if ($request->hasFile('foto_profil')) {
                // Menyimpan di folder: storage/app/public/pekerja-profil
                $fotoPath = $request->file('foto_profil')->store('pekerja-profil', 'public');
            }

            // 2. Update role user menjadi Pekerja (Role 2)
            $user->update(['role' => 2]);
            
            // 3. Buat entri baru di tabel 'pekerja'
            Pekerja::create([
                'user_id' => $user->id,
                'spesialisasi' => $request->spesialisasi,
                'bio' => $request->pengalaman, // Mapping dari input 'pengalaman' ke kolom 'bio'
                'foto_profil' => $fotoPath,
                'is_verified' => false, // Default: Menunggu verifikasi admin
            ]);
        });
        
        return redirect()->route('customer.profile.index')->with('success', 'Pendaftaran berhasil! Akun Anda sedang ditinjau oleh Admin.');
    }
}