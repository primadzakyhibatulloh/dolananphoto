<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log; // Import Log untuk debugging

class PaymentCallbackController extends Controller
{
    /**
     * Handle Midtrans Webhook Notification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request)
    {
        // 1. Konfigurasi Midtrans
        // Pastikan config midtrans sudah di-publish atau gunakan helper config()
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            // 2. Buat Instance Notifikasi dari payload request
            $notif = new Notification();
        } catch (\Exception $e) {
            // Log error jika payload tidak valid
            Log::error('Midtrans Error: ' . $e->getMessage());
            return response(['message' => 'Invalid Notification Payload'], 400);
        }

        // 3. Ambil data transaksi dari notifikasi
        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $order_id = $notif->order_id;
        $fraud = $notif->fraud_status;

        // 4. Cari Data Payment di Database
        // Kita mencari berdasarkan order_id yang dikirim Midtrans
        $payment = Payment::where('order_id', $order_id)->first();

        if (!$payment) {
            Log::warning('Midtrans Callback: Payment not found for Order ID: ' . $order_id);
            return response(['message' => 'Payment not found'], 404);
        }

        // Cari Booking terkait
        $booking = Booking::find($payment->booking_id);

        if (!$booking) {
            Log::warning('Midtrans Callback: Booking not found for Payment ID: ' . $payment->id);
            return response(['message' => 'Booking not found'], 404);
        }

        // 5. Logika Update Status Berdasarkan Response Midtrans
        // Dokumentasi Status: https://docs.midtrans.com/en/after-payment/get-status
        
        $paymentStatus = null;
        $bookingStatus = null;

        if ($transaction == 'capture') {
            // Untuk pembayaran kartu kredit
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $paymentStatus = 'pending';
                    $bookingStatus = 'pending';
                } else {
                    $paymentStatus = 'success';
                    $bookingStatus = 'paid'; // Lunas
                }
            }
        } else if ($transaction == 'settlement') {
            // Pembayaran sukses (Transfer bank, GoPay, dll)
            $paymentStatus = 'success';
            $bookingStatus = 'paid'; // Lunas
        } else if ($transaction == 'pending') {
            // Menunggu pembayaran
            $paymentStatus = 'pending';
            $bookingStatus = 'pending';
        } else if ($transaction == 'deny') {
            // Pembayaran ditolak
            $paymentStatus = 'failure';
            $bookingStatus = 'cancelled';
        } else if ($transaction == 'expire') {
            // Waktu pembayaran habis
            $paymentStatus = 'expire';
            $bookingStatus = 'cancelled';
        } else if ($transaction == 'cancel') {
            // Dibatalkan
            $paymentStatus = 'failure';
            $bookingStatus = 'cancelled';
        }

        // 6. Simpan Perubahan ke Database
        if ($paymentStatus) {
            $payment->status = $paymentStatus;
            
            // Simpan raw response untuk debugging jika perlu (konversi ke JSON)
            $payment->raw_response = json_encode($notif->getResponse());
            
            $payment->save();
        }

        if ($bookingStatus) {
            // Hanya update status booking jika belum completed (menghindari overwrite manual admin)
            if ($booking->status !== 'completed') {
                $booking->status = $bookingStatus;
                $booking->save();
            }
        }

        // Log sukses
        Log::info("Midtrans Notification: Order $order_id processed as $transaction ($paymentStatus)");

        return response(['message' => 'Notification processed successfully'], 200);
    }
}