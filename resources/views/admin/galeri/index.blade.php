@extends('admin.layouts.app')

@section('admin_title', 'Kelola Galeri Foto')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex justify-between items-center mb-8">
        {{-- Judul Besar dengan Ikon Gold --}}
        <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
            <i class="fa-solid fa-images text-primaryGold mr-2"></i> Galeri Foto
        </h1>
        
        {{-- Tombol Upload --}}
        <a href="{{ route('admin.galeri.create') }}" class="px-5 py-2 bg-primaryGold text-darkBg font-bold rounded-lg hover:bg-yellow-600 transition shadow-lg flex items-center gap-2 transform hover:scale-[1.02]">
            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Foto
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl text-green-600 dark:text-green-400"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($galeris as $foto)
            {{-- Kartu Galeri --}}
            <div class="bg-white dark:bg-neutralDark rounded-xl shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700 group hover:shadow-2xl transition-all duration-300 flex flex-col">
                
                {{-- Bagian Gambar --}}
                <div class="relative h-56 overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img src="{{ asset('storage/' . $foto->foto_path) }}" alt="{{ $foto->judul }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    {{-- Badge Kategori --}}
                    <div class="absolute top-3 right-3">
                        <span class="bg-black/70 backdrop-blur-sm text-primaryGold text-xs font-bold px-3 py-1.5 rounded-full border border-primaryGold/30">
                            {{ $foto->kategori->nama_kategori ?? 'Umum' }}
                        </span>
                    </div>
                </div>

                {{-- Bagian Konten --}}
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-heading font-bold text-gray-900 dark:text-white text-lg mb-1 truncate" title="{{ $foto->judul }}">
                        {{ $foto->judul ?? 'Tanpa Judul' }}
                    </h3>
                    
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 flex items-center gap-1">
                        <i class="fa-solid fa-camera text-primaryGold"></i> 
                        <span class="font-medium">Oleh:</span> {{ $foto->pekerja->user->name ?? 'Unknown' }}
                    </p>
                    
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4 line-clamp-2 min-h-[2.5em]">
                        {{ $foto->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}
                    </p>
                    
                    {{-- Footer Kartu (Lokasi & Aksi) --}}
                    <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                        <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1 max-w-[50%] truncate">
                            <i class="fa-solid fa-location-dot text-red-500"></i> {{ $foto->lokasi ?? '-' }}
                        </span>
                        
                        <div class="flex gap-2">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.galeri.edit', $foto->id) }}" class="p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-md" title="Edit">
                                <i class="fa-solid fa-pen text-sm"></i>
                            </a>
                            
                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.galeri.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md" title="Hapus">
                                    <i class="fa-solid fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 dark:bg-gray-800 mb-4 shadow-inner">
                    <i class="fa-solid fa-images text-4xl text-gray-400 dark:text-gray-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Galeri Kosong</h3>
                <p class="text-gray-500 dark:text-gray-400">Belum ada foto yang diunggah ke galeri.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center px-4 py-2 bg-primaryGold text-darkBg font-bold rounded-lg hover:bg-yellow-600 transition shadow-md">
                        <i class="fa-solid fa-plus mr-2"></i> Tambah Foto Pertama
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection