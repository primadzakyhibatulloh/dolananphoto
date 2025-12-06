<?php

namespace App\Http\Controllers\Pekerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Feedback;

class PekerjaDashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama Pekerja (Jadwal, Pendapatan, Rating).
     */
    public function index()
    {
        $user = Auth::user();
        $pekerja = $user->pekerja;

        // Pastikan user memiliki data pekerja
        if (!$pekerja) {
            return redirect()->route('landing')->with('error', 'Data pekerja tidak ditemukan.');
        }

        // 1. Ambil Jadwal Booking (Mendatang & Selesai)
        // Pekerja bisa sebagai fotografer atau mua
        $jadwal = Booking::where(function($query) use ($pekerja) {
                            $query->where('fotografer_id', $pekerja->id)
                                  ->orWhere('mua_id', $pekerja->id);
                        })
                        ->whereIn('status', ['confirmed', 'paid', 'completed']) // Hanya tampilkan yang sudah fix
                        ->with(['user', 'layanan']) // Eager load relasi
                        ->orderBy('tanggal_waktu_mulai', 'desc')
                        ->get();

        // 2. Hitung Statistik Ringkas
        $totalSesiSelesai = $jadwal->where('status', 'completed')->count();
        
        // Hitung Rating Rata-rata dari tabel Feedback
        $avgRating = $pekerja->feedback()->avg('rating') ?? 0;

        // Hitung Estimasi Pendapatan (Sederhana: Base Rate * Jumlah Sesi Selesai)
        // Catatan: Idealnya ada kolom 'komisi_pekerja' di tabel booking/payment untuk akurasi.
        // Di sini kita gunakan asumsi dasar.
        $pendapatanBulanIni = 0;
        $currentMonth = now()->month;
        
        foreach ($jadwal as $booking) {
            if ($booking->status == 'completed' && $booking->tanggal_waktu_mulai->month == $currentMonth) {
                // Asumsi pendapatan = base_rate * durasi
                $pendapatanBulanIni += ($pekerja->base_rate * $booking->durasi_jam);
            }
        }

        return view('pekerja.dashboard', compact('pekerja', 'jadwal', 'totalSesiSelesai', 'avgRating', 'pendapatanBulanIni'));
    }
}