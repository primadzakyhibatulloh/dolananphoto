@extends('admin.layouts.app')

@section('admin_title', 'Edit Layanan')

@section('admin_content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    {{-- Judul Besar --}}
    <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white mb-8">
        <i class="fa-solid fa-pen-to-square text-primaryGold mr-3"></i> Edit Layanan: <strong>{{ $layanan->nama_layanan }}</strong>
    </h1>

    {{-- Form Card --}}
    <div class="bg-white dark:bg-neutralDark p-8 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700">
        
        {{-- Notifikasi Error --}}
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

        <form action="{{ route('admin.layanans.update', $layanan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                
                {{-- Nama Layanan --}}
                <div>
                    <label for="nama_layanan" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fa-solid fa-tag text-primaryGold mr-2"></i> Nama Layanan
                    </label>
                    <input type="text" name="nama_layanan" id="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required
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
                </div>
                
                {{-- Harga Dasar --}}
                <div>
                    <label for="harga_dasar" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fa-solid fa-money-bill-wave text-primaryGold mr-2"></i> Harga Dasar (Rp)
                    </label>
                    <input type="number" name="harga_dasar" id="harga_dasar" value="{{ old('harga_dasar', $layanan->harga_dasar) }}" required min="0"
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
                </div>

                {{-- Ikon FontAwesome --}}
                <div>
                    <label for="ikon_fontawesome" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fa-solid fa-icons text-primaryGold mr-2"></i> Ikon FontAwesome (Class)
                    </label>
                    <input type="text" name="ikon_fontawesome" id="ikon_fontawesome" value="{{ old('ikon_fontawesome', $layanan->ikon_fontawesome) }}"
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
                    
                    {{-- Tampilan Ikon Saat Ini --}}
                    <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Ikon saat ini:</p>
                        <span class="text-3xl text-primaryGold">
                            <i class="{{ $layanan->ikon_fontawesome ?? 'fa-solid fa-question' }}"></i>
                        </span>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fa-solid fa-file-lines text-primaryGold mr-2"></i> Deskripsi
                    </label>
                    <textarea name="deskripsi" id="deskripsi" rows="5" required
                        class="w-full px-4 py-3 rounded-lg 
                               bg-white dark:bg-gray-800 
                               border border-gray-200 dark:border-gray-600 
                               text-gray-900 dark:text-white 
                               placeholder-gray-400
                               focus:outline-none 
                               focus:border-primaryGold 
                               focus:ring-1 focus:ring-primaryGold 
                               transition-colors duration-200">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                </div>
            </div>

            {{-- Footer Aksi --}}
            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                <a href="{{ route('admin.layanans.index') }}" class="px-5 py-2.5 text-gray-600 dark:text-gray-300 font-bold rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    Batal
                </a>
                
                <button type="submit" class="px-6 py-2.5 bg-primaryGold text-darkBg font-bold rounded-lg shadow-lg hover:bg-yellow-600 transition-all transform hover:scale-[1.02]">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Update Layanan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection