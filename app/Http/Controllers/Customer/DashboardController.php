<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Feedback;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Customer (Riwayat Booking).
     */
    public function index()
    {
        $user = Auth::user();
        
        // Ambil semua booking yang dimiliki oleh user yang sedang login
        $bookings = Booking::where('user_id', $user->id)
                            ->with(['layanan', 'fotografer.user', 'mua.user', 'payments'])
                            ->latest()
                            ->get();

        // Ambil ID booking yang sudah memiliki feedback
        $feedback_submitted_ids = Feedback::where('user_id', $user->id)->pluck('booking_id')->toArray();
        
        return view('customer.dashboard', compact('bookings', 'feedback_submitted_ids'));
    }
    
    /**
     * Menampilkan formulir Feedback/Rating setelah booking selesai.
     */
    public function showFeedbackForm(Booking $booking)
    {
        // Pastikan booking adalah milik user yang sedang login dan statusnya 'completed'
        if ($booking->user_id !== Auth::id() || $booking->status !== 'completed') {
            return redirect()->route('customer.dashboard')->with('error', 'Akses ditolak atau booking belum selesai.');
        }

        // Cek apakah feedback sudah ada
        if (Feedback::where('booking_id', $booking->id)->exists()) {
             return redirect()->route('customer.dashboard')->with('warning', 'Anda sudah memberikan ulasan untuk booking ini.');
        }

        // Ambil daftar pekerja yang terlibat dalam booking ini
        $pekerja_terlibat = collect([
            $booking->fotografer, 
            $booking->mua
        ])->filter(); // Filter agar null tidak ikut

        return view('customer.feedback.create', compact('booking', 'pekerja_terlibat'));
    }

    /**
     * Menyimpan Feedback/Rating.
     */
    public function storeFeedback(Request $request, Booking $booking)
    {
        // Pastikan booking adalah milik user yang sedang login dan statusnya 'completed'
        if ($booking->user_id !== Auth::id() || $booking->status !== 'completed') {
            return redirect()->route('customer.dashboard')->with('error', 'Akses ditolak atau booking belum selesai.');
        }

        // Cek apakah feedback sudah ada
        if (Feedback::where('booking_id', $booking->id)->exists()) {
             return redirect()->route('customer.dashboard')->with('warning', 'Anda sudah memberikan ulasan untuk booking ini.');
        }

        $request->validate([
            'rating' => 'required|array',
            'rating.*' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|array',
            'komentar.*' => 'nullable|string|max:500',
        ]);
        
        // Simpan feedback untuk setiap pekerja
        $pekerja_terlibat = collect([$booking->fotografer, $booking->mua])->filter();
        
        foreach ($pekerja_terlibat as $pekerja) {
            if (isset($request->rating[$pekerja->id])) {
                 Feedback::create([
                    'booking_id' => $booking->id,
                    'user_id' => Auth::id(),
                    'pekerja_id' => $pekerja->id,
                    'rating' => $request->rating[$pekerja->id],
                    'komentar' => $request->komentar[$pekerja->id] ?? null,
                ]);
            }
        }

        return redirect()->route('customer.dashboard')->with('success', 'Terima kasih atas ulasan Anda! Rating berhasil disimpan.');
    }
}