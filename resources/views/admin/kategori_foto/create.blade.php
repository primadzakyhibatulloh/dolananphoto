@extends('admin.layouts.app')

@section('admin_title', 'Tambah Kategori')

@section('admin_content')
<div class="max-w-2xl mx-auto py-8">
    {{-- Judul Besar --}}
    <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white mb-8">
        <i class="fa-solid fa-square-plus text-primaryGold mr-2"></i> Tambah Kategori Baru
    </h1>

    {{-- Form Card --}}
    <div class="bg-white dark:bg-neutralDark p-8 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700">
        
        {{-- Penanganan Error --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-lg dark:bg-red-900/40 dark:border-red-800 dark:text-red-300 text-sm">
                <p class="font-bold mb-1 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i> Terjadi Kesalahan:</p>
                <ul class="list-disc list-inside ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kategori-foto.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                {{-- Nama Kategori --}}
                <div>
                    <label for="nama_kategori" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fa-solid fa-photo-film text-primaryGold mr-2"></i> Nama Kategori
                    </label>
                    <input 
                        type="text" 
                        name="nama_kategori" 
                        id="nama_kategori"
                        value="{{ old('nama_kategori') }}" 
                        required 
                        placeholder="Contoh: Pre-Wedding, Graduation"
                        {{-- 
                            PERBAIKAN STYLE:
                            1. bg-white: Latar putih bersih di light mode.
                            2. border-gray-200: Garis tepi sangat halus (tidak hitam) saat tidak aktif.
                            3. focus:border-primaryGold: Saat diklik, garis tepi berubah jadi emas (BUKAN hitam).
                            4. focus:ring-primaryGold: Lingkaran luar emas.
                        --}}
                        class="w-full px-4 py-3 rounded-lg 
                               bg-white dark:bg-gray-800 
                               border border-gray-200 dark:border-gray-600 
                               text-gray-900 dark:text-white 
                               placeholder-gray-400
                               focus:outline-none 
                               focus:border-primaryGold 
                               focus:ring-1 focus:ring-primaryGold 
                               transition-colors duration-200"
                    >
                    @error('nama_kategori')
                        <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            {{-- Footer Aksi --}}
            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                <a href="{{ route('admin.kategori-foto.index') }}" class="px-5 py-2.5 text-gray-600 dark:text-gray-300 font-bold rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    Batal
                </a>
                
                <button type="submit" class="px-6 py-2.5 bg-primaryGold text-darkBg font-bold rounded-lg shadow-lg hover:bg-yellow-600 transition-all transform hover:scale-[1.02]">
                    <i class="fa-solid fa-save mr-1"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection