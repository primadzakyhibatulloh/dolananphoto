@extends('admin.layouts.app')

@section('admin_title', 'Edit Voucher')

@section('admin_content')
<div class="max-w-4xl mx-auto py-8">

    {{-- Header Section: Judul & Tombol Kembali --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-pen-to-square text-primaryGold mr-3"></i> Edit Voucher
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Perbarui detail voucher <span class="font-bold text-gray-700 dark:text-gray-300">{{ $voucher->code }}</span>.
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            {{-- Badge Status --}}
            @if($voucher->isValid($voucher->min_purchase))
                <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 border border-green-200 dark:border-green-800">
                    <i class="fa-solid fa-check-circle mr-2"></i> Aktif
                </span>
            @else
                <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-bold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 border border-red-200 dark:border-red-800">
                    <i class="fa-solid fa-circle-xmark mr-2"></i> Tidak Aktif
                </span>
            @endif

            <a href="{{ route('admin.vouchers.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Formulir Edit</h3>
        </div>

        {{-- Alpine Data: Inisialisasi type dengan data dari database --}}
        <form method="POST" action="{{ route('admin.vouchers.update', $voucher->id) }}" x-data="{ type: '{{ old('type', $voucher->type) }}' }" class="p-6 md:p-8">
            @csrf
            @method('PUT') {{-- PENTING: Method PUT untuk update --}}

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
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5 uppercase font-bold" 
                                value="{{ old('code', $voucher->code) }}" required>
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
                                    <i class="fa-solid" :class="type === 'percent' ? 'fa-percent' : 'fa-rupiah-sign'"></i>
                                </div>
                                <input type="number" name="value" id="value" 
                                    class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                    value="{{ old('value', $voucher->value) }}" required min="1">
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
                        <div class="flex justify-between">
                            <label for="max_uses" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kuota Penggunaan</label>
                            <span class="text-xs text-gray-500">Terpakai: <b>{{ $voucher->used_count }}</b> kali</span>
                        </div>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-users text-gray-400"></i>
                            </div>
                            <input type="number" name="max_uses" id="max_uses" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                value="{{ old('max_uses', $voucher->max_uses) }}" required min="1">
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
                                value="{{ old('min_purchase', $voucher->min_purchase) }}" min="0">
                        </div>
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
                            {{-- Format tanggal harus Y-m-d agar input type="date" bisa membacanya --}}
                            <input type="date" name="expiry_date" id="expiry_date" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors py-2.5" 
                                value="{{ old('expiry_date', optional($voucher->expiry_date)->format('Y-m-d')) }}">
                        </div>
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
                <button type="submit" class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-[1.02]">
                    <i class="fa-solid fa-save mr-2"></i> Perbarui Voucher
                </button>
            </div>

        </form>
    </div>
</div>
@endsection