@extends('admin.layouts.app')

@section('admin_title', 'Edit Feedback')

@section('admin_content')
<div class="max-w-5xl mx-auto py-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-pen-to-square text-primaryGold mr-3"></i> Edit Feedback
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Moderasi konten ulasan untuk Booking #{{ $feedback->booking_id }}.
            </p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.feedback.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Alert Info --}}
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8 dark:bg-yellow-900/30 dark:border-yellow-600">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700 dark:text-yellow-200">
                    Mengubah ulasan pelanggan dapat mempengaruhi integritas data. Pastikan perubahan hanya dilakukan untuk tujuan moderasi (misal: sensor kata kasar).
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Kolom Kiri: Info Booking (Read Only) --}}
        <div class="col-span-1">
            <div class="bg-white dark:bg-neutralDark rounded-xl shadow-lg border border-gray-200 dark:border-gray-700/50 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b pb-2 border-gray-100 dark:border-gray-700">
                    Informasi Transaksi
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Customer</label>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $feedback->user->name ?? 'User Terhapus' }}</p>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Pekerja (Mitra)</label>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $feedback->pekerja->user->name ?? 'N/A' }}</p>
                        <p class="text-xs text-primaryGold">{{ $feedback->pekerja->spesialisasi ?? '' }}</p>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Layanan</label>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $feedback->booking->layanan->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Tanggal Ulasan</label>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $feedback->created_at->format('d F Y, H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Form Edit --}}
        <div class="col-span-1 lg:col-span-2">
            <div class="bg-white dark:bg-neutralDark rounded-xl shadow-lg border border-gray-200 dark:border-gray-700/50 p-6">
                <form action="{{ route('admin.feedback.update', $feedback->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Rating --}}
                    <div class="mb-6">
                        <label for="rating" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Rating Bintang (1-5)</label>
                        <select name="rating" id="rating" class="w-full md:w-1/3 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-primaryGold focus:border-primaryGold">
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating', $feedback->rating) == $i ? 'selected' : '' }}>
                                    {{ $i }} Bintang 
                                    @if($i == 5) (Sempurna) @elseif($i==1) (Buruk) @endif
                                </option>
                            @endfor
                        </select>
                        @error('rating')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Komentar --}}
                    <div class="mb-6">
                        <label for="komentar" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Isi Ulasan / Komentar</label>
                        <textarea name="komentar" id="komentar" rows="6" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-primaryGold focus:border-primaryGold transition-colors"
                            placeholder="Tulis komentar disini..." required>{{ old('komentar', $feedback->komentar) }}</textarea>
                        <p class="text-xs text-gray-500 mt-2 text-right">Maksimal 1000 karakter.</p>
                        @error('komentar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="flex items-center justify-end border-t border-gray-100 dark:border-gray-700 pt-6 mt-6">
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-primaryGold hover:bg-yellow-600 text-white font-bold rounded-lg shadow-md transition-all transform hover:scale-[1.02]">
                            <i class="fa-solid fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection