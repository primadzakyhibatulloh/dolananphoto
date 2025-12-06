@extends('layouts.app')

@section('title', 'Dashboard Saya | PhotoSoed')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8 min-h-screen">

    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4" data-aos="fade-down">
        <h1 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 dark:text-primaryGold">
            Dashboard Anda, {{ Auth::user()->name }}
        </h1>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200 dark:bg-green-900/30 dark:text-green-300 dark:border-green-800" data-aos="fade-up">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('warning'))
        <div class="mb-6 p-4 bg-yellow-100 text-yellow-700 rounded-lg border border-yellow-200 dark:bg-yellow-900/30 dark:text-yellow-300 dark:border-yellow-800" data-aos="fade-up">
            {{ session('warning') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800" data-aos="fade-up">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tombol Aksi Cepat -->
    <div class="mb-10 flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="100">
        <a href="{{ route('customer.booking.create') }}" class="flex items-center gap-2 bg-primaryGold text-darkBg px-6 py-3 rounded-xl font-bold hover:bg-accentKhaki transition duration-300 shadow-goldGlow hover:-translate-y-1 transform">
            <span>+</span> Buat Pesanan Baru
        </a>
        {{-- ✅ PERBAIKAN: Route Edit Profil --}}
        <a href="{{ route('customer.profile.index') }}" class="flex items-center gap-2 bg-white text-gray-700 border border-gray-300 px-6 py-3 rounded-xl font-bold hover:bg-gray-50 hover:text-primaryGold hover:border-primaryGold transition duration-300 dark:bg-neutralDark dark:text-gray-300 dark:border-gray-600 dark:hover:text-primaryGold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Kelola Profil
        </a>
    </div>
    
    <!-- Riwayat Pesanan -->
    <div class="bg-white dark:bg-neutralDark rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-heading font-bold text-gray-900 dark:text-white">
                Riwayat Pesanan & Status
            </h2>
        </div>
        
        <div class="overflow-x-auto">
            @if (isset($bookings) && $bookings->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Belum ada pesanan</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Mulai sesi foto profesional pertama Anda sekarang!</p>
                    <a href="{{ route('customer.booking.create') }}" class="text-primaryGold hover:underline font-bold">Buat Pesanan Sekarang &rarr;</a>
                </div>
            @elseif(isset($bookings))
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-800 text-gray-500 dark:text-gray-400 text-xs uppercase border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-4 font-bold tracking-wider">Order ID</th>
                            <th class="px-6 py-4 font-bold tracking-wider">Layanan</th>
                            <th class="px-6 py-4 font-bold tracking-wider">Tanggal Sesi</th>
                            <th class="px-6 py-4 font-bold tracking-wider">Total Bayar</th>
                            <th class="px-6 py-4 font-bold tracking-wider">Status</th>
                            <th class="px-6 py-4 font-bold tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors text-sm">
                                <td class="px-6 py-4 font-bold text-primaryGold">#{{ $booking->id }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-gray-300">
                                    {{-- ✅ PERBAIKAN: Menggunakan nama_layanan --}}
                                    {{ $booking->layanan->nama_layanan ?? 'Custom Service' }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($booking->tanggal_waktu_mulai)->format('d M Y') }}
                                    <span class="text-xs text-gray-400 block">{{ \Carbon\Carbon::parse($booking->tanggal_waktu_mulai)->format('H:i') }} WIB</span>
                                </td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white font-bold whitespace-nowrap">
                                    Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClass = match($booking->status) {
                                            'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300',
                                            'confirmed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
                                            'paid' => 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300', // Status 'paid' diubah menjadi hijau
                                            'completed' => 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300',
                                            'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
                                            default => 'bg-gray-100 text-gray-800'
                                        };
                                    @endphp
                                    <span class="inline-flex px-3 py-1 text-xs font-bold leading-5 rounded-full uppercase tracking-wide {{ $statusClass }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right space-x-3">
                                    @if($booking->status == 'pending')
                                        @if(isset($booking->payment->midtrans_transaction_id))
                                            <a href="{{ route('customer.booking.invoice', $booking->id) }}" class="text-primaryGold hover:text-accentKhaki font-bold hover:underline">
                                                Bayar Sekarang
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-xs">Menunggu Konfirmasi</span>
                                        @endif
                                    @elseif($booking->status == 'completed' && !in_array($booking->id, $feedback_submitted_ids ?? []))
                                        {{-- Placeholder jika ada fitur rating --}}
                                        <span class="text-gray-400 text-xs">Selesai</span>
                                    @elseif($booking->status != 'cancelled')
                                        <a href="{{ route('customer.booking.invoice', $booking->id) }}" class="text-gray-500 hover:text-primaryGold font-medium transition-colors">
                                            Invoice
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>


@endsection