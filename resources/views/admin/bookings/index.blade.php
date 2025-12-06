@extends('admin.layouts.app')

@section('admin_title', 'Kelola Booking')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">
    
    {{-- Judul Besar --}}
    <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white mb-8">
        <i class="fa-solid fa-calendar-days text-primaryGold mr-3"></i> Kelola Booking
    </h1>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl text-green-600 dark:text-green-400"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Card Tabel (Mewah dan Dual-Mode) --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6">
            <h3 class="text-xl font-heading text-gray-900 dark:text-white">Daftar Semua Booking</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                
                {{-- Header Tabel --}}
                <thead class="bg-gray-100 dark:bg-gray-800/80">
                    <tr>
                        <th class="w-16 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">ID</th>
                        <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Customer</th>
                        <th class="w-1/6 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Layanan</th>
                        <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Tanggal Sesi</th>
                        <th class="w-1/6 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Total Harga</th>
                        <th class="w-24 py-4 px-6 text-center text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Status</th>
                        <th class="w-32 py-4 px-6 text-right text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                
                {{-- Body Tabel --}}
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors duration-200">
                            {{-- ID --}}
                            <td class="py-4 px-6 text-gray-900 dark:text-gray-300 font-bold">#{{ $booking->id }}</td>
                            
                            {{-- Customer --}}
                            <td class="py-4 px-6 whitespace-nowrap font-medium text-gray-900 dark:text-white">{{ $booking->user->name }}</td>
                            
                            {{-- Layanan --}}
                            <td class="py-4 px-6 whitespace-nowrap text-primaryGold font-bold">{{ $booking->layanan->nama_layanan }}</td>
                            
                            {{-- Tanggal Sesi --}}
                            <td class="py-4 px-6 whitespace-nowrap text-gray-600 dark:text-gray-400">
                                {{ \Carbon\Carbon::parse($booking->tanggal_sesi)->translatedFormat('d M Y H:i') }}
                            </td>
                            
                            {{-- Total Harga --}}
                            <td class="py-4 px-6 whitespace-nowrap text-lg text-gray-900 dark:text-white font-bold">
                                Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>
                            
                            {{-- Status --}}
                            <td class="py-4 px-6 whitespace-nowrap text-center">
                                @php
                                    // Mapping warna status
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                                        'confirmed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                                        'paid' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                        'completed' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300',
                                        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                    ];
                                    $statusClass = $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300';
                                @endphp
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 rounded-full {{ $statusClass }} capitalize">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            
                            {{-- Aksi (Rata Kanan) --}}
                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm space-x-2">
                                
                                {{-- Tombol Detail --}}
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors shadow-md">
                                    <i class="fa-solid fa-circle-info mr-1"></i> Detail
                                </a>

                                {{-- Tombol Hapus (Form) --}}
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus booking #{{ $booking->id }} ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors shadow-md">
                                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fa-solid fa-box-open text-5xl mb-4 text-gray-300 dark:text-gray-700"></i>
                                <p class="text-lg font-medium">Tidak ada data booking yang tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection