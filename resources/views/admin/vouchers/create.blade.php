@extends('admin.layouts.app')

@section('admin_title', 'Buat Voucher Baru')

@section('admin_content')
<div class="max-w-4xl mx-auto py-8">

    {{-- Header Section: Judul & Tombol Kembali --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-plus-circle text-primaryGold mr-3"></i> Buat Voucher Baru
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Buat kode promo baru untuk meningkatkan penjualan.
            </p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.vouchers.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Detail Voucher</h3>
        </div>

        {{-- Menggunakan x-data untuk logika tipe diskon --}}
        <form method="POST" action="{{ route('admin.vouchers.store') }}" x-data="{ type: '{{ old('type', 'percent') }}' }" class="p-6 md:p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Bagian Kiri: Informasi Dasar --}}
                <div class="space-y-6">
                    <h4 class="text-lg font-semibold text-primaryGold border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                        <i class="fa-solid fa-tag mr-2"></i> Identitas & Nilai
                    </h4>

                    {{-- Input Kode Voucher --}}
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode Voucher</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-font text-gray-400"></i>
                            </div>
                            <input type="text" name="code" id="code" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5 uppercase placeholder-gray-400" 
                                placeholder="CONTOH: DISKON10" value="{{ old('code') }}" required>
                        </div>
                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Grid Tipe & Nilai --}}
                    <div class="grid grid-cols-2 gap-4">
                        {{-- Tipe Diskon --}}
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Diskon</label>
                            <select name="type" id="type" x-model="type"
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5">
                                <option value="percent">Persentase (%)</option>
                                <option value="fixed">Nominal (Rp)</option>
                            </select>
                        </div>

                        {{-- Nilai Diskon --}}
                        <div>
                            <label for="value" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nilai (<span x-text="type === 'percent' ? '%' : 'Rp'"></span>)
                            </label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    {{-- Icon berubah sesuai tipe --}}
                                    <i class="fa-solid" :class="type === 'percent' ? 'fa-percent' : 'fa-rupiah-sign'"></i>
                                </div>
                                <input type="number" name="value" id="value" 
                                    class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                    value="{{ old('value') }}" required min="1">
                            </div>
                            @error('value')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Bagian Kanan: Batasan & Durasi --}}
                <div class="space-y-6">
                    <h4 class="text-lg font-semibold text-primaryGold border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                        <i class="fa-solid fa-sliders mr-2"></i> Pengaturan Batasan
                    </h4>

                    {{-- Maksimum Penggunaan --}}
                    <div>
                        <label for="max_uses" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kuota Penggunaan (Kali)</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-users text-gray-400"></i>
                            </div>
                            <input type="number" name="max_uses" id="max_uses" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                placeholder="Contoh: 100" value="{{ old('max_uses') }}" required min="1">
                        </div>
                        @error('max_uses')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Minimal Pembelian --}}
                    <div>
                        <label for="min_purchase" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Minimal Pembelian (Rp)</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-400 font-bold text-xs">Rp</span>
                            </div>
                            <input type="number" name="min_purchase" id="min_purchase" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                placeholder="0 jika tidak ada batas" value="{{ old('min_purchase', 0) }}" min="0">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Isi 0 jika voucher bisa dipakai tanpa minimal belanja.</p>
                        @error('min_purchase')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Masa Berlaku --}}
                    <div>
                        <label for="expiry_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Berlaku Sampai (Opsional)</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-calendar text-gray-400"></i>
                            </div>
                            <input type="date" name="expiry_date" id="expiry_date" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                value="{{ old('expiry_date') }}">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Kosongkan jika voucher berlaku selamanya.</p>
                        @error('expiry_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-10 flex items-center justify-end gap-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('admin.vouchers.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primaryGold dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700 transition-all">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-primaryGold rounded-lg shadow-md hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primaryGold transition-all transform hover:scale-[1.02]">
                    <i class="fa-solid fa-save mr-2"></i> Simpan Voucher
                </button>
            </div>

        </form>
    </div>
</div>
@endsection