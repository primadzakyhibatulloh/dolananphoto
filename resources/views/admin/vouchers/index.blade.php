@extends('admin.layouts.app')

@section('admin_title', 'Kelola Voucher')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-ticket text-primaryGold mr-3"></i> Kelola Voucher
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Atur kode promo dan diskon untuk menarik pelanggan.
            </p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.vouchers.create') }}" class="inline-flex items-center px-5 py-2.5 bg-primaryGold text-white font-bold rounded-lg shadow-lg hover:bg-yellow-600 hover:scale-[1.02] transition-all duration-200">
                <i class="fa-solid fa-plus mr-2"></i> Buat Voucher Baru
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tabel Voucher --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Daftar Kode Promo</h3>
            <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                Total: {{ $vouchers->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-100 dark:bg-gray-800/80">
                    <tr>
                        <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Kode Voucher</th>
                        <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Nilai Diskon</th>
                        <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Masa Berlaku</th>
                        <th class="w-1/6 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Penggunaan</th>
                        <th class="w-1/6 py-4 px-6 text-center text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Status</th>
                        <th class="w-1/6 py-4 px-6 text-right text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                    @forelse($vouchers as $voucher)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors duration-200">
                            
                            {{-- Kolom Kode --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="bg-yellow-50 dark:bg-yellow-900/30 p-2 rounded-lg text-primaryGold">
                                        <i class="fa-solid fa-tag text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="block text-lg font-mono font-bold text-gray-900 dark:text-white tracking-wide">
                                            {{ $voucher->code }}
                                        </span>
                                        <span class="text-xs text-gray-500">Min. Belanja: Rp{{ number_format($voucher->min_purchase, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Kolom Nilai Diskon --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($voucher->type === 'percent')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        <i class="fa-solid fa-percent mr-1 text-xs"></i> {{ $voucher->value }}%
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Rp{{ number_format($voucher->value, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>

                            {{-- Kolom Tanggal --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                @if($voucher->expiry_date)
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $voucher->expiry_date->format('d M Y') }}</span>
                                        <span class="text-xs text-gray-400">
                                            {{ $voucher->expiry_date->diffForHumans() }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-green-600 dark:text-green-400 font-medium">
                                        <i class="fa-solid fa-infinity mr-1"></i> Selamanya
                                    </span>
                                @endif
                            </td>

                            {{-- Kolom Penggunaan --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="w-full max-w-[100px]">
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $voucher->used_count }}</span>
                                        <span class="text-gray-500">of {{ $voucher->max_uses }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700">
                                        @php
                                            $percent = ($voucher->max_uses > 0) ? ($voucher->used_count / $voucher->max_uses) * 100 : 0;
                                            $color = $percent >= 100 ? 'bg-red-500' : 'bg-primaryGold';
                                        @endphp
                                        <div class="{{ $color }} h-1.5 rounded-full" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>
                            </td>

                            {{-- Kolom Status --}}
                            <td class="py-4 px-6 whitespace-nowrap text-center">
                                @php
                                    $isExpired = $voucher->expiry_date && $voucher->expiry_date->isPast();
                                    $isLimitReached = $voucher->used_count >= $voucher->max_uses;
                                @endphp

                                @if($isLimitReached)
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                        Habis
                                    </span>
                                @elseif($isExpired)
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                        Kadaluarsa
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Aktif
                                    </span>
                                @endif
                            </td>

                            {{-- Kolom Aksi --}}
                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.vouchers.edit', $voucher->id) }}" class="p-2 text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-gray-700 rounded-lg transition-colors" title="Edit Voucher">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus voucher {{ $voucher->code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-gray-700 rounded-lg transition-colors" title="Hapus Voucher">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-ticket-simple text-4xl mb-4 text-gray-300 dark:text-gray-600"></i>
                                    <p class="text-lg font-medium">Belum ada voucher yang dibuat.</p>
                                    <p class="text-sm">Silakan buat voucher baru untuk memulai promo.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination (Jika pakai paginate di controller) --}}
        @if(method_exists($vouchers, 'links'))
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $vouchers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection