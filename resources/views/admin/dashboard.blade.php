@extends('admin.layouts.app')

@section('admin_title', 'Dashboard Overview')

@section('admin_content')
    <h1 class="text-4xl font-heading font-bold text-gray-900 dark:text-primaryGold mb-8">
        Dashboard Overview
    </h1>
    
    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg dark:bg-green-800 dark:text-white">{{ session('success') }}</div>
    @endif

    <!-- Kartu Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <!-- Kartu 1: Total Pendapatan -->
        <div class="bg-white dark:bg-neutralDark p-6 rounded-lg shadow-xl border border-gray-200 dark:border-primaryGold/30" data-aos="fade-up">
            <p class="text-sm font-body text-gray-500 dark:text-gray-400">Total Pendapatan (Sukses)</p>
            <h2 class="text-3xl font-heading font-extrabold text-primaryGold mt-1">
                Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </h2>
        </div>
        <!-- Kartu 2: Total User -->
        <div class="bg-white dark:bg-neutralDark p-6 rounded-lg shadow-xl border border-gray-200 dark:border-primaryGold/30" data-aos="fade-up" data-aos-delay="100">
            <p class="text-sm font-body text-gray-500 dark:text-gray-400">Total Customer</p>
            <h2 class="text-3xl font-heading font-extrabold text-gray-900 dark:text-white mt-1">
                {{ $totalUsers ?? 0 }}
            </h2>
        </div>
        <!-- Kartu 3: Total Pekerja Aktif -->
        <div class="bg-white dark:bg-neutralDark p-6 rounded-lg shadow-xl border border-gray-200 dark:border-primaryGold/30" data-aos="fade-up" data-aos-delay="200">
            <p class="text-sm font-body text-gray-500 dark:text-gray-400">Total Pekerja Aktif</p>
            <h2 class="text-3xl font-heading font-extrabold text-accentKhaki mt-1">
                {{ $totalPekerja ?? 0 }}
            </h2>
        </div>
         <!-- Kartu 4: Total Booking -->
        <div class="bg-white dark:bg-neutralDark p-6 rounded-lg shadow-xl border border-gray-200 dark:border-primaryGold/30" data-aos="fade-up" data-aos-delay="300">
            <p class="text-sm font-body text-gray-500 dark:text-gray-400">Booking Selesai</p>
            <h2 class="text-3xl font-heading font-extrabold text-primaryGold/80 dark:text-white mt-1">
                {{ $completedBookings ?? 'XX' }}
            </h2>
        </div>
    </div>

    <!-- Chart & Aktivitas Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Chart Pekerja -->
        <div class="lg:col-span-2 bg-white dark:bg-neutralDark p-6 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700" data-aos="fade-up">
            <h3 class="text-xl font-heading text-gray-900 dark:text-white mb-4">Pekerja Berdasarkan Spesialisasi</h3>
            
            <div class="h-80 flex items-center justify-center">
                @if(isset($chartData))
                    <!-- Placeholder untuk Chart.js/D3.js -->
                    <p class="text-gray-500">
                        
                        Chart di sini: Fotografer ({{ $chartData['counts'][0] ?? 0 }}), MUA ({{ $chartData['counts'][1] ?? 0 }})
                    </p>
                @else
                    <p class="text-gray-500">Data chart belum tersedia.</p>
                @endif
            </div>
        </div>
        
        <!-- Kolom Aktivitas Terbaru -->
        <div class="lg:col-span-1 bg-white dark:bg-neutralDark p-6 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-xl font-heading text-gray-900 dark:text-white mb-4">Aktivitas Terbaru</h3>
            <ul class="space-y-4 text-sm">
                <li class="p-3 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <span class="text-gray-700 dark:text-gray-300">Booking Baru: John Doe</span>
                    <span class="text-xs text-primaryGold">5m ago</span>
                </li>
                 <li class="p-3 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <span class="text-gray-700 dark:text-gray-300">Pembayaran Sukses: #INV-123</span>
                    <span class="text-xs text-green-500">1h ago</span>
                </li>
            </ul>
        </div>
    </div>
@endsection