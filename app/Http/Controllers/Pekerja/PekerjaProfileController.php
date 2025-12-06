<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Jika ada fitur upload foto nanti
use App\Models\User; // Import Model User
use App\Models\Pekerja; // Import Model Pekerja

class PekerjaProfileController extends Controller
{
    /**
     * Tampilkan formulir edit profil pekerja.
     */
    public function edit()
    {
        $user = Auth::user();
        $pekerja = $user->pekerja;

        return view('pekerja.profile', compact('user', 'pekerja'));
    }

    /**
     * Memperbarui data profil pekerja.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        /** @var \App\Models\Pekerja $pekerja */
        $pekerja = $user->pekerja;

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            // Spesialisasi biasanya tidak boleh diubah sembarangan setelah diverifikasi
            // 'spesialisasi' => 'required|in:fotografer,makeup artist', 
            'base_rate' => 'required|numeric|min:0',
            'bio' => 'required|string|max:1000',
            'portofolio_link' => 'nullable|url',
        ]);

        // 1. Update data User (Nama)
        $user->update([
            'name' => $request->name,
        ]);

        // 2. Update data Pekerja (Detail Profesi)
        $pekerja->update([
            'base_rate' => $request->base_rate,
            'bio' => $request->bio,
            'portofolio_link' => $request->portofolio_link,
        ]);

        return redirect()->route('pekerja.profile.edit')->with('success', 'Profil profesional Anda berhasil diperbarui.');
    }
}