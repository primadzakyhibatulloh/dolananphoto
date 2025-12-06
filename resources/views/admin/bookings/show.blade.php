@extends('admin.layouts.app')

@section('admin_title', 'Detail Booking ID: ' . $booking->id)

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
            <i class="fa-solid fa-calendar-check text-primaryGold mr-2"></i> Detail Booking #{{ $booking->id }}
        </h1>
        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg dark:bg-green-900/30 dark:border-green-800 dark:text-green-300 shadow-sm">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Kolom Kiri: Detail Booking & Customer --}}
        <div class="lg:col-span-2 space-y-8">
            
            {{-- Detail Booking --}}
            <div class="bg-white dark:bg-neutralDark p-6 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700">
                <h2 class="text-xl font-bold text-primaryGold mb-4 border-b pb-2 border-gray-200 dark:border-gray-700">
                    Informasi Booking
                </h2>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-4 text-gray-700 dark:text-gray-300">
                    <div class="font-medium">Layanan:</div>
                    <div class="font-bold">{{ $booking->layanan->nama_layanan }}</div>

                    <div class="font-medium">Tanggal Sesi:</div>
                    <div class="font-bold">{{ \Carbon\Carbon::parse($booking->tanggal_sesi)->translatedFormat('d F Y H:i') }}</div>

                    <div class="font-medium">Status Saat Ini:</div>
                    <div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            @if($booking->status === 'paid') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                            @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                            @elseif($booking->status === 'completed') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                            @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300 @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    <div class="font-medium">Catatan Customer:</div>
                    <div class="italic text-sm">{{ $booking->catatan ?? 'Tidak ada catatan.' }}</div>
                </dl>
            </div>
            
            {{-- Detail Customer --}}
            <div class="bg-white dark:bg-neutralDark p-6 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700">
                <h2 class="text-xl font-bold text-primaryGold mb-4 border-b pb-2 border-gray-200 dark:border-gray-700">
                    Informasi Customer
                </h2>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-4 text-gray-700 dark:text-gray-300">
                    <div class="font-medium">Nama:</div>
                    <div class="font-bold">{{ $booking->user->name }}</div>

                    <div class="font-medium">Email:</div>
                    <div>{{ $booking->user->email }}</div>
                    
                    {{-- Tambahkan detail customer lain jika ada (misal: telepon) --}}
                </dl>
            </div>

            {{-- Detail Pekerja --}}
            <div class="bg-white dark:bg-neutralDark p-6 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700">
                <h2 class="text-xl font-bold text-primaryGold mb-4 border-b pb-2 border-gray-200 dark:border-gray-700">
                    Pekerja Ditugaskan
                </h2>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-4 text-gray-700 dark:text-gray-300">
                    <div class="font-medium">Fotografer:</div>
                    <div class="font-bold">
                        {{ $booking->fotografer ? $booking->fotografer->user->name : 'Belum ditugaskan' }}
                    </div>

                    <div class="font-medium">MUA:</div>
                    <div class="font-bold">
                        {{ $booking->mua ? $booking->mua->user->name : 'Belum ditugaskan' }}
                    </div>
                </dl>
                {{-- Form untuk Update Pekerja bisa diletakkan di bawah ini --}}
            </div>

        </div>

        {{-- Kolom Kanan: Detail Keuangan & Aksi --}}
        <div>
            {{-- Detail Keuangan --}}
            <div class="bg-white dark:bg-neutralDark p-6 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 mb-8">
                <h2 class="text-xl font-bold text-primaryGold mb-4 border-b pb-2 border-gray-200 dark:border-gray-700">
                    Detail Pembayaran
                </h2>
                <dl class="space-y-3 text-gray-700 dark:text-gray-300">
                    <div class="flex justify-between">
                        <dt>Harga Layanan:</dt>
                        <dd>Rp {{ number_format($booking->layanan->harga_dasar, 0, ',', '.') }}</dd>
                    </div>

                    @if($booking->voucher)
                    <div class="flex justify-between text-red-500">
                        <dt>Diskon Voucher ({{ $booking->voucher->kode }}):</dt>
                        <dd>- Rp {{ number_format($booking->potongan_voucher, 0, ',', '.') }}</dd>
                    </div>
                    @endif
                    
                    <div class="flex justify-between pt-2 border-t font-bold text-lg border-gray-300 dark:border-gray-600">
                        <dt>TOTAL AKHIR:</dt>
                        <dd class="text-primaryGold">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</dd>
                    </div>
                </dl>
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    Pembayaran: {{ $booking->payments->count() ? 'Sudah Ada' : 'Belum Ada' }}
                </p>
            </div>

            {{-- Form Update Status --}}
            <div class="bg-white dark:bg-neutralDark p-6 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700">
                <h2 class="text-xl font-bold text-primaryGold mb-4 border-b pb-2 border-gray-200 dark:border-gray-700">
                    Aksi Admin
                </h2>
                
                <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ubah Status Booking</label>
                        <select name="status" id="status" required
                            class="w-full px-4 py-2 border rounded-lg bg-gray-50 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                            @foreach(['pending', 'confirmed', 'paid', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $booking->status === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition">
                        Update Status
                    </button>
                </form>

                {{-- Tombol Hapus --}}
                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus booking ini?')" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">
                        Hapus Booking
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection