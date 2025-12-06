@extends('admin.layouts.app')

@section('admin_title', 'Kelola Feedback & Rating')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-star text-primaryGold mr-3"></i> Kelola Feedback
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Pantau kepuasan pelanggan dan moderasi ulasan untuk mitra pekerja.
            </p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tabel Feedback --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Daftar Ulasan Masuk</h3>
            <span class="bg-primaryGold/10 text-primaryGold text-xs font-bold px-3 py-1 rounded-full">
                Total: {{ $feedback->count() }}
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-100 dark:bg-gray-800/80">
                    <tr class="text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Pekerja (Mitra)</th>
                        <th class="py-4 px-6">Rating</th>
                        <th class="py-4 px-6 w-1/3">Komentar</th>
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                    @forelse($feedback as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors duration-200">
                            
                            {{-- Customer --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs">
                                        {{ substr($item->user->name ?? 'G', 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $item->user->name ?? 'Guest/Terhapus' }}</div>
                                        <div class="text-xs text-gray-500">Booking #{{ $item->booking_id }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Pekerja --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-primaryGold/20 flex items-center justify-center text-primaryGold font-bold text-xs">
                                        {{ substr($item->pekerja->user->name ?? 'P', 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-300">{{ $item->pekerja->user->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500 capitalize">{{ $item->pekerja->spesialisasi ?? 'Umum' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Rating Bintang --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="flex items-center text-yellow-400 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $item->rating)
                                            <i class="fa-solid fa-star"></i>
                                        @else
                                            <i class="fa-regular fa-star text-gray-300 dark:text-gray-600"></i>
                                        @endif
                                    @endfor
                                    <span class="ml-2 text-gray-600 dark:text-gray-400 text-xs font-semibold">({{ $item->rating }}.0)</span>
                                </div>
                            </td>

                            {{-- Komentar --}}
                            <td class="py-4 px-6">
                                <div class="text-sm text-gray-700 dark:text-gray-300 italic">
                                    "{{ Str::limit($item->komentar, 80, '...') }}"
                                </div>
                            </td>

                            {{-- Tanggal --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                            {{-- Aksi --}}
                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    
                                    {{-- Tombol Edit (BARU) --}}
                                    <a href="{{ route('admin.feedback.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/20 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-colors">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.feedback.destroy', $item->id) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors bg-red-50 dark:bg-red-900/20 px-3 py-1.5 rounded-lg hover:bg-red-100">
                                            <i class="fa-solid fa-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-regular fa-comments text-4xl mb-4 text-gray-300 dark:text-gray-600"></i>
                                    <p class="font-medium">Belum ada ulasan yang masuk.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination (Optional) --}}
        @if(method_exists($feedback, 'links'))
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $feedback->links() }}
            </div>
        @endif
    </div>
</div>
@endsection