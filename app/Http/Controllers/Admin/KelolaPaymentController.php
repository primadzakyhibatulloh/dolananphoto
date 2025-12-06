<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class KelolaPaymentController extends Controller
{
    /**
     * Menampilkan daftar semua Log Pembayaran.
     */
    public function index()
    {
        $payments = Payment::with('booking.user')->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Menampilkan Preview Invoice Siap Cetak.
     * Tidak perlu library, cukup return view HTML.
     */
    public function cetakPdf($id)
    {
        // Ambil data payment beserta relasi yang dalam (deep eager loading)
        // Agar data di invoice lengkap (Nama layanan, fotografer, dll)
        $payment = Payment::with([
            'booking.user', 
            'booking.layanan', 
            'booking.fotografer.user', 
            'booking.mua.user'
        ])->findOrFail($id);

        // Return view khusus yang didesain untuk print
        return view('admin.payments.invoice_print', compact('payment'));
    }

    /**
     * Menghapus Log Pembayaran.
     */
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        
        // Hapus data
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Riwayat pembayaran berhasil dihapus.');
    }
}