<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelolaBookingController extends Controller
{
    /**
     * Menampilkan daftar semua Booking. (Method: GET /admin/bookings)
     */
    public function index()
    {
        $bookings = Booking::with(['user', 'layanan', 'fotografer.user', 'mua.user', 'payments'])
                            ->latest()
                            ->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Menampilkan detail booking spesifik. (Method: GET /admin/bookings/{booking})
     * Ini menangani tombol "Detail".
     */
    public function show(Booking $booking)
    {
        // PERBAIKAN: Menghapus 'voucher' dari daftar load karena data tersebut disimpan 
        // sebagai kolom langsung (voucher_code, discount_amount) di model Booking.
        $booking->load(['user', 'layanan', 'fotografer.user', 'mua.user', 'payments']); 
        
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Menampilkan form edit booking dan update status.
     * Dalam konteks admin, dialihkan ke halaman 'show' untuk manajemen terpusat.
     */
    public function edit(Booking $booking)
    {
        // Dialihkan ke halaman detail (show)
        return redirect()->route('admin.bookings.show', $booking)->with('info', 'Gunakan halaman detail untuk mengelola booking.');
    }

    /**
     * Memperbarui status booking. (Method: PUT/PATCH /admin/bookings/{booking})
     */
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'paid', 'completed', 'cancelled'])],
            // Anda bisa menambahkan validasi untuk penugasan pekerja di sini jika diperlukan
        ]);

        $booking->update(['status' => $request->status]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Status booking berhasil diperbarui.');
    }

    /**
     * Menghapus booking. (Method: DELETE /admin/bookings/{booking})
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}