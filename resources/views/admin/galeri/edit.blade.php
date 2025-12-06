@extends('admin.layouts.app')

@section('admin_title', 'Edit Foto Galeri')

@section('admin_content')
<div class="max-w-4xl mx-auto py-8">
    {{-- Judul Besar --}}
    <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white mb-8">
        <i class="fa-solid fa-pen-to-square text-primaryGold mr-2"></i> Edit Foto Galeri
    </h1>

    {{-- Form Card --}}
    <div class="bg-white dark:bg-neutralDark p-8 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700">
        
        {{-- Penanganan Error --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-lg dark:bg-red-900/40 dark:border-red-800 dark:text-red-300 text-sm shadow-sm">
                <p class="font-bold mb-1 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i> Terjadi Kesalahan:</p>
                <ul class="list-disc list-inside ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-8">
                
                {{-- Grid: Pekerja & Kategori --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Pekerja --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fa-solid fa-user-tie text-primaryGold mr-2"></i> Fotografer / MUA
                        </label>
                        <select name="pekerja_id" required 
                            class="w-full px-4 py-3 rounded-lg 
                                   bg-white dark:bg-gray-800 
                                   border border-gray-200 dark:border-gray-600 
                                   text-gray-900 dark:text-white 
                                   focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold 
                                   transition-colors duration-200">
                            @foreach($pekerjas as $pekerja)
                                <option value="{{ $pekerja->id }}" {{ old('pekerja_id', $galeri->pekerja_id) == $pekerja->id ? 'selected' : '' }}>
                                    {{ $pekerja->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fa-solid fa-tags text-primaryGold mr-2"></i> Kategori
                        </label>
                        <select name="kategori_foto_id" 
                            class="w-full px-4 py-3 rounded-lg 
                                   bg-white dark:bg-gray-800 
                                   border border-gray-200 dark:border-gray-600 
                                   text-gray-900 dark:text-white 
                                   focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold 
                                   transition-colors duration-200">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_foto_id', $galeri->kategori_foto_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Area Preview & Upload --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start bg-gray-50 dark:bg-gray-800/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                    
                    {{-- Kolom Kiri: Foto Lama --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                            <i class="fa-solid fa-image text-primaryGold mr-2"></i> Foto Saat Ini
                        </label>
                        <div class="relative rounded-lg overflow-hidden shadow-lg border border-gray-200 dark:border-gray-600">
                            <img src="{{ asset('storage/' . $galeri->foto_path) }}" class="w-full object-cover aspect-video hover:scale-105 transition-transform duration-500">
                        </div>
                    </div>

                    {{-- Kolom Kanan: Upload Baru --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                            <i class="fa-solid fa-cloud-arrow-up text-primaryGold mr-2"></i> Ganti Foto (Opsional)
                        </label>
                        
                        <div class="relative border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center hover:border-primaryGold hover:bg-white dark:hover:bg-gray-800 transition-all duration-300 cursor-pointer group bg-white dark:bg-gray-800">
                            <input type="file" name="foto" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <div class="p-2 bg-gray-100 dark:bg-gray-700 rounded-full group-hover:bg-primaryGold/10 transition-colors">
                                    <i class="fa-solid fa-camera-rotate text-2xl text-gray-400 group-hover:text-primaryGold transition-colors"></i>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-300">
                                    <span class="font-bold text-primaryGold">Klik untuk mengganti</span>
                                </div>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Biarkan kosong jika tidak berubah.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Grid: Judul & Lokasi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fa-solid fa-heading text-primaryGold mr-2"></i> Judul Foto
                        </label>
                        <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}"
                            class="w-full px-4 py-3 rounded-lg 
                                   bg-white dark:bg-gray-800 
                                   border border-gray-200 dark:border-gray-600 
                                   text-gray-900 dark:text-white 
                                   focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold 
                                   transition-colors duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fa-solid fa-location-dot text-primaryGold mr-2"></i> Lokasi
                        </label>
                        <input type="text" name="lokasi" value="{{ old('lokasi', $galeri->lokasi) }}"
                            class="w-full px-4 py-3 rounded-lg 
                                   bg-white dark:bg-gray-800 
                                   border border-gray-200 dark:border-gray-600 
                                   text-gray-900 dark:text-white 
                                   focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold 
                                   transition-colors duration-200">
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fa-solid fa-align-left text-primaryGold mr-2"></i> Deskripsi
                    </label>
                    <textarea name="deskripsi" rows="4" 
                        class="w-full px-4 py-3 rounded-lg 
                               bg-white dark:bg-gray-800 
                               border border-gray-200 dark:border-gray-600 
                               text-gray-900 dark:text-white 
                               focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold 
                               transition-colors duration-200">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                </div>
            </div>

            {{-- Footer Aksi --}}
            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                <a href="{{ route('admin.galeri.index') }}" class="px-5 py-2.5 text-gray-600 dark:text-gray-300 font-bold rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    Batal
                </a>
                
                <button type="submit" class="px-6 py-2.5 bg-primaryGold text-darkBg font-bold rounded-lg shadow-lg hover:bg-yellow-600 transition-all transform hover:scale-[1.02]">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection