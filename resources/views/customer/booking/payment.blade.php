@extends('layouts.app')

@section('title', 'Pembayaran | PhotoSoed')

@section('content')
<div class="min-h-screen py-20 bg-darkBg text-white flex items-center justify-center">
    <div class="bg-neutralDark p-8 rounded-xl shadow-goldGlow border border-primaryGold/50 max-w-md w-full text-center">
        
        <h2 class="text-3xl font-heading font-bold text-primaryGold mb-4">Selesaikan Pembayaran</h2>
        
        <p class="text-gray-300 mb-6">Order ID: <span class="font-bold">{{ $booking->payment->order_id ?? '-' }}</span></p>

        <div class="bg-darkBg p-4 rounded-lg mb-8 border border-gray-700">
            <p class="text-sm text-gray-400">Total Tagihan</p>
            <h1 class="text-4xl font-bold text-white">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</h1>
        </div>

        <button id="pay-button" class="w-full py-4 bg-primaryGold text-darkBg font-bold text-lg rounded-full hover:bg-white transition-all shadow-lg">
            Bayar Sekarang
        </button>
        
        <div class="mt-4 text-xs text-gray-500">
            <p>Jangan tutup halaman ini sampai pembayaran selesai.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        // SnapToken dikirim dari Controller
        snap.pay('{{ $snapToken }}', {
            // Callback jika sukses
            onSuccess: function(result){
                // RAHASIA ACTIVE SYNC: Redirect sambil bawa order_id dari result Midtrans
                window.location.href = "{{ route('customer.booking.success') }}?order_id=" + result.order_id;
            },
            // Callback jika pending
            onPending: function(result){
                // Pending juga kita redirect supaya Controller cek status & update database jadi 'pending'
                window.location.href = "{{ route('customer.booking.success') }}?order_id=" + result.order_id;
            },
            // Callback jika error
            onError: function(result){
                alert("Pembayaran gagal!");
                console.log(result);
                location.reload(); // Reload halaman agar user bisa mencoba lagi
            },
            // Callback jika ditutup
            onClose: function(){
                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    };
</script>
@endpush