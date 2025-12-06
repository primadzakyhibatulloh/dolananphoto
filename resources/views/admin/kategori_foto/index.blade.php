@extends('admin.layouts.app')

@section('admin_title', 'Kelola Kategori Galeri')

@section('admin_content')
<div class="max-w-4xl mx-auto py-8">
    <div class="flex justify-between items-center mb-8">
        {{-- Judul Besar dengan ikon Gold, teks gelap di Light Mode --}}
        <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
            <i class="fa-solid fa-tags text-primaryGold mr-2"></i> Kategori Galeri
        </h1>
        
        {{-- Tombol Tambah dengan aksen Gold dan shadow --}}
        <a href="{{ route('admin.kategori-foto.create') }}" class="px-5 py-2 bg-primaryGold text-darkBg font-bold rounded-lg hover:bg-yellow-600 transition shadow-lg flex items-center gap-2 transform hover:scale-[1.02]">
            <i class="fa-solid fa-plus"></i> Tambah Kategori
        </a>
    </div>

    {{-- Notifikasi Sukses (Disesuaikan untuk dual-mode) --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl text-green-600 dark:text-green-400"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Card Tabel (Mewah dan Dual-Mode) --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            {{-- Header Tabel (Latar belakang terang di Light Mode, teks gelap) --}}
            <thead class="bg-gray-100 dark:bg-gray-800/80">
                <tr>
                    <th class="w-3/4 px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Nama Kategori</th>
                    <th class="w-1/4 px-6 py-4 text-right text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            
            {{-- Body Tabel --}}
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                @forelse($kategoris as $kategori)
                {{-- Efek Hover Baris (abu-abu sangat muda di Light Mode, abu-abu gelap di Dark Mode) --}}
                <tr class="hover:bg-gray-50 transition-colors duration-200 dark:hover:bg-gray-800/50">
                    <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white">
                        {{-- Ikon Gold yang terlihat baik di Light dan Dark Mode --}}
                        <i class="fa-solid fa-photo-film text-primaryGold mr-3"></i> {{ $kategori->nama_kategori }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        
                        {{-- Tombol Edit (Biru Solid di Light Mode) --}}
                        <a href="{{ route('admin.kategori-foto.edit', $kategori->id) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition-colors shadow-md">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </a>
                        
                        {{-- Tombol Hapus (Merah Solid di Light Mode) --}}
                        <form action="{{ route('admin.kategori-foto.destroy', $kategori->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori {{ $kategori->nama_kategori }}? Semua foto di kategori ini tidak akan terhapus, tetapi kategorinya akan hilang.');">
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
                    <td colspan="2" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        <div class="flex flex-col items-center justify-center">
                            {{-- Ikon No Data (Kontras di Light Mode) --}}
                            <i class="fa-solid fa-folder-open text-5xl mb-4 text-gray-300 dark:text-gray-700"></i>
                            <p class="text-lg font-medium text-gray-700 dark:text-gray-300">Belum ada kategori galeri yang dibuat.</p>
                            <p class="text-sm mt-1 text-gray-500 dark:text-gray-400">Silakan tambahkan kategori foto baru untuk mulai mengelola galeri.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection