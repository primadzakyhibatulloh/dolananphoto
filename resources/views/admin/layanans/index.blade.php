@extends('admin.layouts.app')

@section('admin_title', 'Kelola Layanan')

@section('admin_content')

<div class="max-w-7xl mx-auto py-8">
    {{-- Header dan Tombol Tambah --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">Daftar Layanan</h1>
        
        <a href="{{ route('admin.layanans.create') }}" class="px-5 py-2 bg-primaryGold text-darkBg font-bold rounded-lg hover:bg-yellow-600 transition shadow-lg flex items-center gap-2 transform hover:scale-[1.02]">
            <i class="fa-solid fa-plus"></i> Tambah Layanan
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl text-green-600 dark:text-green-400"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Konten Tabel dengan desain mewah dan dual-mode --}}
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:bg-neutralDark dark:border-gray-700/50">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                {{-- Header Tabel --}}
                <thead class="bg-gray-100 dark:bg-gray-800/80">
                    <tr>
                        <th class="w-16 px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Ikon</th>
                        <th class="w-1/5 px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Nama Layanan</th>
                        <th class="w-40 px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Harga Dasar</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Deskripsi</th>
                        
                        {{-- PERUBAHAN: text-right diubah menjadi text-center --}}
                        <th class="w-48 px-6 py-4 text-center text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                
                {{-- Body Tabel --}}
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                    @forelse($layanans as $layanan)
                    <tr class="hover:bg-gray-50 transition-colors duration-200 dark:hover:bg-gray-800/50">
                        {{-- Kolom Ikon --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="w-10 h-10 flex items-center justify-center bg-gray-200 rounded-full mx-auto shadow-sm dark:bg-gray-900">
                                <i class="{{ $layanan->ikon_fontawesome ?? 'fa-solid fa-camera' }} text-primaryGold text-xl"></i>
                            </div>
                        </td>
                        
                        {{-- Kolom Nama Layanan --}}
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white tracking-wide">
                            {{ $layanan->nama_layanan }}
                        </td>
                        
                        {{-- Kolom Harga Dasar --}}
                        <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-primaryGold">
                            Rp {{ number_format($layanan->harga_dasar, 0, ',', '.') }}
                        </td>
                        
                        {{-- Kolom Deskripsi --}}
                        <td class="px-6 py-4 max-w-xl text-sm text-gray-600 dark:text-gray-400">
                            {{ Str::limit($layanan->deskripsi, 100) }}
                        </td>
                        
                        {{-- Kolom Aksi (Konten tetap rata kanan agar tombol di pojok) --}}
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.layanans.edit', $layanan->id) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition-colors shadow-md">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>
                            
                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.layanans.destroy', $layanan->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus layanan {{ $layanan->nama_layanan }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition-colors shadow-md">
                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-500 dark:text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-box-open text-5xl mb-4 text-gray-300 dark:text-gray-700"></i>
                                <p class="text-xl font-bold text-gray-700 dark:text-gray-300">Belum ada data layanan.</p>
                                <p class="text-md mt-1 text-gray-500 dark:text-gray-400">Silakan tambahkan layanan baru untuk memulai.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection