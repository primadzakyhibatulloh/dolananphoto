@extends('admin.layouts.app')

@section('admin_title', 'Kelola Payments')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-file-invoice-dollar text-primaryGold mr-3"></i> Log Pembayaran
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Monitoring riwayat transaksi yang masuk dari Payment Gateway.
            </p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Daftar Transaksi</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-100 dark:bg-gray-800/80">
                    <tr class="text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">
                        <th class="py-4 px-6">Order ID</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Layanan</th>
                        <th class="py-4 px-6">Jumlah</th>
                        <th class="py-4 px-6">Metode</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            {{-- Order ID --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="font-mono font-bold text-gray-900 dark:text-white">{{ $payment->order_id }}</span>
                                <div class="text-xs text-gray-500 mt-1">Ref: #{{ $payment->booking_id }}</div>
                            </td>

                            {{-- Customer --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $payment->booking->user->name ?? 'User Terhapus' }}
                            </td>

                            {{-- Layanan --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $payment->booking->layanan->nama ?? '-' }}
                            </td>

                            {{-- Jumlah --}}
                            <td class="py-4 px-6 whitespace-nowrap font-bold text-gray-900 dark:text-white">
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            {{-- Metode --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400 capitalize">
                                {{ str_replace('_', ' ', $payment->method) ?? 'Manual' }}
                            </td>

                            {{-- Status --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                        'success' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'settlement' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'capture' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'deny' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        'expire' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        'cancel' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        'failure' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                    ];
                                    $class = $statusClasses[$payment->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex px-3 py-1 text-xs font-bold leading-5 rounded-full uppercase {{ $class }}">
                                    {{ $payment->status }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Tombol Print (Membuka Tab Baru) --}}
                                    <a href="{{ route('admin.payments.cetak-pdf', $payment->id) }}" target="_blank" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition-colors" title="Cetak Invoice">
                                        <i class="fa-solid fa-print"></i>
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus history pembayaran ini? Data Booking terkait tidak akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors" title="Hapus Log">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-file-invoice-dollar text-4xl mb-4 text-gray-300 dark:text-gray-600"></i>
                                    <p>Belum ada transaksi pembayaran.</p>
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