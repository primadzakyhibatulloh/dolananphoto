@extends('layouts.app')

@section('title', 'Dashboard Pekerja')

@section('content')
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-heading font-bold text-primaryGold mb-8">
            Dashboard Pekerja ({{ Auth::user()->pekerja->spesialisasi ?? 'N/A' }})
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card Rating -->
            <div class="bg-neutralDark p-6 rounded-lg shadow-xl border border-primaryGold/30">
                <p class="text-sm font-body text-gray-400">Rating Rata-rata</p>
                <h2 class="text-3xl font-heading font-extrabold text-white mt-1">
                    4.8 / 5
                </h2>
            </div>
             <!-- Card Pendapatan Bulan Ini -->
            <div class="bg-neutralDark p-6 rounded-lg shadow-xl border border-primaryGold/30">
                <p class="text-sm font-body text-gray-400">Pendapatan Bulan Ini</p>
                <h2 class="text-3xl font-heading font-extrabold text-accentKhaki mt-1">
                    Rp 7.500.000
                </h2>
            </div>
             <!-- Card Total Sesi -->
            <div class="bg-neutralDark p-6 rounded-lg shadow-xl border border-primaryGold/30">
                <p class="text-sm font-body text-gray-400">Total Sesi Selesai</p>
                <h2 class="text-3xl font-heading font-extrabold text-white mt-1">
                    35
                </h2>
            </div>
        </div>

        <!-- Section Jadwal -->
        <h2 class="text-3xl font-heading text-white mb-6 border-b border-gray-700 pb-2">
            Jadwal Sesi Mendatang
        </h2>

        {{-- Logika untuk menampilkan jadwal --}}
        @if (isset($jadwal) && $jadwal->count() > 0)
            <p class="text-gray-400">Tabel Jadwal Anda ada di sini...</p>
        @else
            <p class="text-gray-500 bg-neutralDark p-4 rounded-lg">Tidak ada sesi yang dijadwalkan saat ini.</p>
        @endif

    </div>
@endsection