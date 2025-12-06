@extends('layouts.app')

@section('title', 'Invoice #' . ($booking->payment->order_id ?? 'PS-'.$booking->id))

@section('content')

<!-- BACKGROUND UTAMA (Gelap/Terang mengikuti Tema Web) -->

<div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-10 transition-colors duration-500 font-sans">

<!-- NAVBAR TOMBOL AKSI (Hanya tampil di Layar, Hilang saat Print) -->
<div class="max-w-[210mm] mx-auto mb-6 px-4 flex flex-col sm:flex-row justify-between items-center print:hidden gap-4">
    <a href="{{ route('customer.dashboard') }}" class="flex items-center text-gray-600 dark:text-gray-400 hover:text-primaryGold transition font-medium">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali
    </a>
    <div class="flex gap-3">
        <button onclick="window.print()" class="flex items-center px-5 py-2.5 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition shadow-lg dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak / Simpan PDF
        </button>
    </div>
</div>

<!-- KERTAS A4 (Fixed Width 210mm) -->
<!-- Shadow memberikan efek kertas melayang di atas background -->
<div id="invoice-paper" class="bg-white w-full sm:w-[210mm] min-h-[297mm] mx-auto p-[15mm] sm:p-[20mm] relative shadow-2xl text-gray-900 print:shadow-none print:w-full print:m-0 print:p-0">
    
    <!-- HEADER: LOGO & JUDUL -->
    <div class="flex justify-between items-start border-b-2 border-gray-800 pb-6 mb-8">
        <div class="flex flex-col">
            <!-- Ganti Text ini dengan <img> Logo jika ada -->
            <h1 class="text-4xl font-serif font-bold text-gray-900 tracking-tight">PhotoSoed<span class="text-primaryGold">.</span></h1>
            <p class="text-sm text-gray-500 mt-1 tracking-wide">PROFESSIONAL STUDIO</p>
        </div>
        <div class="text-right">
            <h2 class="text-5xl font-sans font-black text-gray-200 uppercase tracking-widest leading-none">Invoice</h2>
            <p class="text-sm font-bold text-gray-600 mt-2">#{{ $booking->payment->order_id ?? 'PS-'.$booking->id }}</p>
        </div>
    </div>

    <!-- INFO PERUSAHAAN & CUSTOMER -->
    <div class="grid grid-cols-2 gap-12 mb-10 text-sm">
        <!-- DARI -->
        <div>
            <h3 class="font-bold text-gray-400 uppercase text-xs tracking-wider mb-2">Diterbitkan Oleh:</h3>
            <p class="font-bold text-lg text-gray-900">PhotoSoed Studio</p>
            <div class="text-gray-600 mt-1 leading-relaxed">
                Jl. Fotografi No. 10, Jakarta Selatan<br>
                DKI Jakarta, 12345<br>
                support@photosoed.com<br>
                +62 812-3456-7890
            </div>
        </div>

        <!-- KEPADA -->
        <div class="text-right">
            <h3 class="font-bold text-gray-400 uppercase text-xs tracking-wider mb-2">Ditagihkan Kepada:</h3>
            <p class="font-bold text-lg text-gray-900">{{ $booking->user->name }}</p>
            <div class="text-gray-600 mt-1 leading-relaxed">
                {{ $booking->user->email }}<br>
                Customer ID: CUST-{{ str_pad($booking->user->id, 4, '0', STR_PAD_LEFT) }}<br>
                <span class="block mt-2 font-medium">Tgl. Invoice: {{ \Carbon\Carbon::parse($booking->created_at)->format('d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- WATERMARK STATUS (Stempel) -->
    <!-- Posisi Absolute agar menimpa tapi transparan -->
    @php
        $statusLabel = match($booking->status) {
            'paid', 'completed' => 'LUNAS',
            'pending' => 'UNPAID',
            'cancelled' => 'VOID',
            default => strtoupper($booking->status)
        };
        $statusColor = match($booking->status) {
            'paid', 'completed' => 'border-green-600 text-green-600',
            'pending' => 'border-gray-300 text-gray-300', // Abu-abu agar terlihat seperti draft
            'cancelled' => 'border-red-600 text-red-600',
            default => 'border-gray-400 text-gray-400'
        };
    @endphp
    <div class="absolute top-[35mm] left-1/2 transform -translate-x-1/2 opacity-[0.15] pointer-events-none print:opacity-[0.1]">
        <span class="text-[120px] font-black uppercase tracking-widest {{ $statusColor }} border-[10px] px-10 rounded-xl transform -rotate-12 inline-block">
            {{ $statusLabel }}
        </span>
    </div>

    <!-- TABEL ITEM -->
    <!-- HANYA MENAMPILKAN ITEM BERHARGA (Layanan Utama) -->
    <div class="mb-8">
        <table class="w-full text-sm">
            <thead class="border-y-2 border-gray-900">
                <tr class="text-left">
                    <th class="py-3 font-bold uppercase tracking-wider w-[45%]">Deskripsi Layanan</th>
                    <th class="py-3 font-bold uppercase tracking-wider text-center w-[15%]">Durasi/Qty</th>
                    <th class="py-3 font-bold uppercase tracking-wider text-right w-[20%]">Harga</th>
                    <th class="py-3 font-bold uppercase tracking-wider text-right w-[20%]">Total</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                
                <!-- Item 1: Paket Utama -->
                <tr class="border-b border-gray-200">
                    <td class="py-4 pr-4">
                        <p class="font-bold text-gray-900">{{ $booking->layanan->nama }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Paket Dasar Fotografi (Termasuk Biaya Jasa Pekerja)</p>
                    </td>
                    <td class="py-4 text-center">1 Paket</td>
                    <td class="py-4 text-right">Rp{{ number_format($booking->layanan->harga_dasar, 0, ',', '.') }}</td>
                    <td class="py-4 text-right font-medium">Rp{{ number_format($booking->layanan->harga_dasar, 0, ',', '.') }}</td>
                </tr>

            </tbody>
        </table>
    </div>

    <!-- TOTAL & NOTES -->
    <div class="flex flex-row justify-between mt-8">
        <!-- Kolom Kiri: Catatan, Lokasi, Waktu, & Pekerja -->
        <div class="w-[55%] pr-8">
            <div class="mb-6">
                <h4 class="font-bold text-xs uppercase text-gray-400 tracking-wider mb-2">Detail Lokasi & Waktu:</h4>
                <div class="bg-gray-50 p-4 rounded border border-gray-200 text-sm text-gray-700">
                    {{-- Menggunakan null coalescing operator untuk menghindari error jika explode gagal --}}
                    <p><span class="font-bold">Lokasi:</span> {{ explode('.', $booking->catatan)[0] ?? '-' }}</p> 
                    <p class="mt-1"><span class="font-bold">Waktu:</span> {{ $booking->tanggal_waktu_mulai->format('d M Y, H:i') }} - {{ $booking->tanggal_waktu_akhir->format('H:i') }} WIB</p>
                </div>
            </div>

            <!-- Bagian BARU: Detail Tim Profesional -->
            <div class="mb-6">
                <h4 class="font-bold text-xs uppercase text-gray-400 tracking-wider mb-2">Detail Tim Profesional:</h4>
                <div class="bg-gray-50 p-4 rounded border border-gray-200 text-sm text-gray-700">
                    <p class="mb-1"><span class="font-bold">Fotografer:</span> {{ $booking->fotografer->user->name }}</p>
                    @if($booking->mua)
                        <p><span class="font-bold">MUA:</span> {{ $booking->mua->user->name }}</p>
                    @else
                        <p class="text-gray-500 italic">MUA tidak dipilih dalam pesanan ini.</p>
                    @endif
                </div>
            </div>
            
            <div>
                <h4 class="font-bold text-xs uppercase text-gray-400 tracking-wider mb-2">Metode Pembayaran:</h4>
                <p class="text-sm text-gray-700">QRIS / Bank Transfer (Midtrans Payment Gateway)</p>
                @if($booking->status == 'paid')
                    <p class="text-xs text-green-600 font-bold mt-1">✓ Pembayaran Diterima</p>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Perhitungan Total -->
        <div class="w-[40%]">
            <div class="flex justify-between py-2 text-sm text-gray-600">
                <!-- Subtotal disesuaikan menjadi harga_dasar + biaya fotografer + biaya mua yang dihitung di Controller -->
                <span>Subtotal</span>
                <span>Rp{{ number_format($booking->total_harga + $booking->discount_amount, 0, ',', '.') }}</span>
            </div>
            
            @if($booking->discount_amount > 0)
            <div class="flex justify-between py-2 text-sm text-green-600 font-medium">
                <span>Voucher Diskon</span>
                <span>- Rp{{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif

            <!-- GRAND TOTAL -->
            <div class="flex justify-between py-4 mt-2 border-t-2 border-gray-900 items-center">
                <span class="font-bold text-lg text-gray-900 uppercase">Total Bayar</span>
                <span class="font-black text-2xl text-primaryGold">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- FOOTER HALAMAN (Sticky di bawah A4) -->
    <div class="absolute bottom-[15mm] left-[15mm] right-[15mm] text-center border-t border-gray-200 pt-6">
        <p class="text-gray-900 font-bold text-sm mb-1">Terima Kasih atas Kepercayaan Anda</p>
        <p class="text-xs text-gray-500">
            Invoice ini sah dan diterbitkan secara komputerisasi.<br>
            Syarat & Ketentuan berlaku sesuai kebijakan PhotoSoed Studio.
        </p>
    </div>

</div>


</div>

<!-- CSS KHUSUS PRINT -->

<style>
@media print {
@page {
size: A4;
margin: 0; /* Penting: Hilangkan margin default browser */
}

body {
    margin: 0;
    padding: 0;
    background-color: white !important;
    -webkit-print-color-adjust: exact !important; /* Paksa cetak warna background/font */
    print-color-adjust: exact !important;
}

/* Sembunyikan elemen non-invoice */
nav, footer, .print\:hidden {
    display: none !important;
}

/* Reset style container agar pas A4 */
.min-h-screen {
    padding: 0 !important;
    height: auto !important;
    background: white !important;
}

#invoice-paper {
    width: 210mm !important;
    min-height: 297mm !important;
    margin: 0 !important;
    padding: 20mm !important; /* Margin kertas fisik */
    box-shadow: none !important;
    border: none !important;
    position: absolute;
    top: 0;
    left: 0;
}

/* Pastikan teks hitam pekat saat diprint */
.text-gray-500, .text-gray-600, .text-gray-400 {
    color: #4b5563 !important;
}


}
</style>

@endsection