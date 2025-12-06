<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pekerja;
use App\Models\Payment;
use App\Models\Voucher;
use Carbon\Carbon;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction; // Penting untuk cek status
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /**
     * Menampilkan halaman form create booking.
     */
    public function create()
    {
        $layanans = Layanan::all();
        $fotografer = Pekerja::where('spesialisasi', 'fotografer')->where('is_verified', true)->with('user')->get();
        $mua = Pekerja::where('spesialisasi', 'makeup artist')->where('is_verified', true)->with('user')->get();

        return view('customer.booking.create', compact('layanans', 'fotografer', 'mua'));
    }

    /**
     * Validasi Voucher via AJAX.
     */
    public function validateVoucher(Request $request)
    {
        $code = $request->input('code');
        $subtotal = $request->input('subtotal');
        
        $voucher = Voucher::where('code', $code)->where('is_active', true)->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak valid.'], 404);
        }
        
        // Asumsi model Voucher memiliki metode isValid
        if (!$voucher->isValid($subtotal)) {
             $message = 'Voucher tidak dapat digunakan.';
             if ($voucher->expiry_date && now()->greaterThan($voucher->expiry_date)) {
                 $message = 'Kode voucher sudah kadaluarsa.';
             } elseif ($voucher->used_count >= $voucher->max_uses) {
                 $message = 'Kode voucher telah habis.';
             } elseif ($subtotal < $voucher->min_purchase) {
                 $message = 'Minimal pembelian Rp' . number_format($voucher->min_purchase) . ' tidak terpenuhi.';
             }

            return response()->json(['valid' => false, 'message' => $message], 400);
        }

        $discount = 0;
        if ($voucher->type === 'fixed') {
            $discount = min($voucher->value, $subtotal);
        } else { // percent
            $discount = $subtotal * ($voucher->value / 100);
        }

        return response()->json([
            'valid' => true, 
            'discount' => round($discount), 
            'message' => 'Voucher berhasil diterapkan!',
            'code' => $code
        ]);
    }

    /**
     * Proses penyimpanan booking dan inisiasi pembayaran Midtrans.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Form
        $request->validate([
            'layanan_id' => 'required|exists:layanan,id',
            'fotografer_id' => 'required|exists:pekerja,id',
            'mua_id' => 'nullable|exists:pekerja,id',
            'tanggal_waktu_mulai' => 'required|date|after:now',
            'durasi_jam' => 'required|numeric|min:1',
            'lokasi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
            'voucher_code' => ['nullable', 'string', Rule::exists('vouchers', 'code')->where('is_active', true)],
        ]);

        $user = Auth::user();
        $layanan = Layanan::find($request->layanan_id);
        $fotografer = Pekerja::find($request->fotografer_id);
        $mua = $request->mua_id ? Pekerja::find($request->mua_id) : null;
        
        $durasiJam = (float) $request->durasi_jam;

        // 2. Hitung Total Harga
        $rate_fotografer = $fotografer->base_rate * $durasiJam;
        $rate_mua = $mua ? ($mua->base_rate * $durasiJam) : 0;
        
        $subtotal = $layanan->harga_dasar + $rate_fotografer + $rate_mua;
        $discount_amount = 0;

        // 3. Terapkan Voucher (Final Server Side Check)
        if ($request->voucher_code) {
            $voucher = Voucher::where('code', $request->voucher_code)->first();
            // Asumsi model Voucher memiliki metode isValid
            if ($voucher && $voucher->isValid($subtotal)) {
                if ($voucher->type === 'fixed') {
                    $discount_amount = min($voucher->value, $subtotal);
                } else {
                    $discount_amount = $subtotal * ($voucher->value / 100);
                }
            } else {
                // Jika voucher tidak valid saat submit, hapus code-nya
                $request->request->set('voucher_code', null); 
            }
        }

        $total_harga = round($subtotal - $discount_amount);

        // 4. Simpan Booking ke Database
        $booking = Booking::create([
            'user_id' => $user->id,
            'layanan_id' => $layanan->id,
            'fotografer_id' => $fotografer->id,
            'mua_id' => $mua ? $mua->id : null,
            'tanggal_waktu_mulai' => $request->tanggal_waktu_mulai,
            'tanggal_waktu_akhir' => Carbon::parse($request->tanggal_waktu_mulai)->addHours($durasiJam),
            'catatan' => $request->lokasi . '. ' . $request->catatan,
            'total_harga' => $total_harga,
            'discount_amount' => round($discount_amount),
            'voucher_code' => $request->voucher_code,
            'status' => 'pending',
        ]);

        // 5. Integrasi Midtrans Snap
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        $order_id = 'PS-' . $booking->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => (int) $total_harga,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'item_details' => [
                [
                    'id' => 'SUBTOTAL',
                    'price' => (int) $subtotal,
                    'quantity' => 1,
                    'name' => "Layanan: " . $layanan->nama,
                ],
                [
                    'id' => 'DISC',
                    'price' => (int) -$discount_amount,
                    'quantity' => 1,
                    'name' => "Diskon Voucher",
                ]
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            // Simpan data Payment Awal
            Payment::create([
                'booking_id' => $booking->id,
                'order_id' => $order_id,
                'amount' => $total_harga,
                'status' => 'pending',
                'midtrans_transaction_id' => $snapToken,
            ]);

            // Redirect ke halaman pembayaran dengan Token
            return view('customer.booking.payment', compact('booking', 'snapToken'));

        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
            return redirect()->route('customer.dashboard')->with('error', 'Gagal memproses pembayaran. ' . $e->getMessage());
        }
    }

    /**
     * Halaman Sukses Pembayaran (Active Sync Midtrans).
     * Dipanggil saat user diarahkan balik dari Midtrans/Halaman Payment.
     * * Nama metode ini dikoreksi menjadi paymentSuccess untuk mencocokkan route.
     */
    public function paymentSuccess(Request $request)
    {
        // 1. Ambil Order ID dari URL (disisipkan Midtrans saat redirect)
        $orderId = $request->query('order_id');

        if (!$orderId) {
            return redirect()->route('customer.dashboard')->with('error', 'Data pesanan tidak ditemukan.');
        }

        // 2. Setup Config Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // 3. Tembak Status Langsung ke Midtrans
        try {
            // Gunakan Midtrans\Transaction untuk mengambil status real-time
            $rawStatus = Transaction::status($orderId);
            
            // Konversi paksa ke Object agar lebih mudah diakses
            $midtransStatus = json_decode(json_encode($rawStatus));
            
            $transactionStatus = $midtransStatus->transaction_status;
            $fraud = $midtransStatus->fraud_status ?? null;
            
        } catch (\Exception $e) {
            Log::error('Midtrans Status Check Error: ' . $e->getMessage());
            return redirect()->route('customer.dashboard')->with('error', 'Gagal cek status pembayaran: ' . $e->getMessage());
        }

        // 4. Ambil Data Lokal
        $payment = Payment::where('order_id', $orderId)->first();
        
        if (!$payment) {
            return redirect()->route('customer.dashboard')->with('error', 'Data pembayaran lokal tidak ditemukan.');
        }

        $booking = Booking::find($payment->booking_id);

        // 5. Update Database Berdasarkan Jawaban Midtrans
        $status_final = 'pending'; // Default

        if ($transactionStatus == 'capture') {
            if ($fraud == 'challenge') {
                $status_final = 'pending';
            } else {
                $status_final = 'success';
            }
        } else if ($transactionStatus == 'settlement') {
            $status_final = 'success';
        } else if ($transactionStatus == 'pending') {
            $status_final = 'pending';
        } else if ($transactionStatus == 'deny') {
            $status_final = 'failed';
        } else if ($transactionStatus == 'expire') {
            $status_final = 'failed';
        } else if ($transactionStatus == 'cancel') {
            $status_final = 'failed';
        }

        // Update Payment
        $payment->status = $status_final;
        $payment->save();

        // Update Booking
        if ($status_final == 'success') {
            // Hanya update jadi paid jika status sebelumnya bukan paid (mencegah double count voucher)
            if ($booking->status !== 'paid') {
                $booking->status = 'paid';
                
                // Increment penggunaan voucher HANYA jika baru lunas sekarang
                if ($booking->voucher_code) {
                     $voucher = Voucher::where('code', $booking->voucher_code)->first();
                     if ($voucher) $voucher->increment('used_count');
                }
            }
        } else if ($status_final == 'failed') {
            $booking->status = 'cancelled';
        }
        
        $booking->save();

        // 6. Redirect ke Dashboard dengan Pesan
        if ($status_final == 'success') {
            return redirect()->route('customer.dashboard')->with('success', 'Pembayaran Berhasil! Pesanan Anda telah dikonfirmasi.');
        } else if ($status_final == 'pending') {
            return redirect()->route('customer.dashboard')->with('warning', 'Menunggu pembayaran Anda. Silakan selesaikan pembayaran.');
        } else {
            return redirect()->route('customer.dashboard')->with('error', 'Pembayaran Gagal atau Dibatalkan.');
        }
    }

    /**
     * Menampilkan Invoice Detail.
     */
    public function showInvoice($id)
    {
        // Ambil booking dengan semua relasinya
        $booking = Booking::with(['layanan', 'fotografer.user', 'mua.user', 'payment', 'user'])
             ->findOrFail($id);

        // Keamanan: Pastikan yang buka invoice adalah pemilik bookingnya sendiri
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('customer.booking.invoice', compact('booking'));
    }
}