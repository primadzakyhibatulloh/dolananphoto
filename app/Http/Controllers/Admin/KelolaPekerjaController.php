<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pekerja;
use Illuminate\Http\Request;

class KelolaPekerjaController extends Controller
{
    public function index()
    {
        $pelamar = Pekerja::where('is_verified', false)->with('user')->get();
        $pekerja_aktif = Pekerja::where('is_verified', true)->with('user')->get();

        return view('admin.pekerja.index', compact('pelamar', 'pekerja_aktif'));
    }

    public function verifikasi(Pekerja $pekerja)
    {
        if (!$pekerja->is_verified) {
            $pekerja->update(['is_verified' => true]);
            // Opsional: Ubah role user jadi 2 (Pekerja) jika belum
            $pekerja->user->update(['role' => 2]); 
            
            return redirect()->back()->with('success', 'Pekerja ' . $pekerja->user->name . ' berhasil diverifikasi.');
        }
        return redirect()->back()->with('warning', 'Pekerja ini sudah aktif.');
    }

    /**
     * Menghapus data pekerja (Downgrade kembali jadi user biasa).
     */
    public function destroy($id)
    {
        $pekerja = Pekerja::findOrFail($id);
        $user = $pekerja->user;

        // 1. Hapus data pekerja
        $pekerja->delete();

        // 2. Kembalikan role user menjadi Customer (1)
        // Agar dia tetap bisa login sebagai customer biasa
        if ($user) {
            $user->update(['role' => 1]);
        }

        return redirect()->back()->with('success', 'Data pekerja dihapus. User kembali menjadi Customer biasa.');
    }
}