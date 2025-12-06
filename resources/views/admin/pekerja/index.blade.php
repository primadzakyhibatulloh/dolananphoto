@extends('admin.layouts.app')

@section('admin_title', 'Kelola Pekerja & Pelamar')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-user-tie text-primaryGold mr-3"></i> Kelola Mitra Pekerja
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Verifikasi pelamar baru dan kelola daftar pekerja profesional yang aktif.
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
    @if(session('warning'))
        <div class="mb-6 p-4 bg-yellow-100 border border-yellow-200 text-yellow-800 rounded-xl shadow-md flex items-center gap-3 dark:bg-yellow-900/40 dark:border-yellow-800 dark:text-yellow-300">
            <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            <span class="font-medium">{{ session('warning') }}</span>
        </div>
    @endif

    {{-- Main Content with Alpine Tabs --}}
    <div x-data="{ tab: 'aktif' }">

        {{-- Tab Navigation --}}
        <div class="flex space-x-1 bg-gray-100 dark:bg-gray-800/50 p-1 rounded-xl mb-6 w-fit">
            <button @click="tab = 'aktif'" 
                :class="{'bg-white dark:bg-neutralDark text-primaryGold shadow-sm': tab === 'aktif', 'text-gray-500 hover:text-gray-700 dark:text-gray-400': tab !== 'aktif'}" 
                class="px-6 py-2.5 text-sm font-bold rounded-lg transition-all duration-200 flex items-center gap-2">
                <i class="fa-solid fa-briefcase"></i>
                Pekerja Aktif
                <span class="ml-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 py-0.5 px-2 rounded-full text-xs">
                    {{ $pekerja_aktif->count() }}
                </span>
            </button>
            <button @click="tab = 'pelamar'" 
                :class="{'bg-white dark:bg-neutralDark text-red-600 shadow-sm': tab === 'pelamar', 'text-gray-500 hover:text-gray-700 dark:text-gray-400': tab !== 'pelamar'}" 
                class="px-6 py-2.5 text-sm font-bold rounded-lg transition-all duration-200 flex items-center gap-2">
                <i class="fa-solid fa-user-clock"></i>
                Pelamar Baru
                @if($pelamar->count() > 0)
                    <span class="ml-2 bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs animate-pulse">
                        {{ $pelamar->count() }}
                    </span>
                @else
                    <span class="ml-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 py-0.5 px-2 rounded-full text-xs">0</span>
                @endif
            </button>
        </div>

        {{-- TAB 1: PEKERJA AKTIF --}}
        <div x-show="tab === 'aktif'" x-transition.opacity.duration.300ms>
            <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                        <thead class="bg-gray-100 dark:bg-gray-800/80">
                            <tr>
                                <th class="w-1/3 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Mitra</th>
                                <th class="w-1/6 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Spesialisasi</th>
                                <th class="w-1/3 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Bio / Pengalaman</th>
                                <th class="w-1/6 py-4 px-6 text-right text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                            @forelse($pekerja_aktif as $pekerja)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    {{-- Kolom Mitra --}}
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if($pekerja->foto_profil)
                                                    <img class="h-10 w-10 rounded-full object-cover border border-gray-300" 
                                                         src="{{ asset('storage/' . $pekerja->foto_profil) }}" 
                                                         alt="{{ $pekerja->user->name }}">
                                                @else
                                                    <div class="h-10 w-10 rounded-full bg-primaryGold/20 flex items-center justify-center text-primaryGold font-bold text-lg border border-primaryGold/30">
                                                        {{ substr($pekerja->user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $pekerja->user->name }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">Bergabung: {{ $pekerja->created_at->format('d M Y') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom Spesialisasi --}}
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 capitalize">
                                            {{ $pekerja->spesialisasi }}
                                        </span>
                                    </td>

                                    {{-- Kolom Bio --}}
                                    <td class="py-4 px-6">
                                        <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2" title="{{ $pekerja->bio }}">
                                            {{ Str::limit($pekerja->bio ?? 'Belum ada bio.', 60) }}
                                        </p>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="py-4 px-6 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-3">
                                            {{-- Tombol Delete (SUDAH DIPERBAIKI) --}}
                                            <form action="{{ route('admin.pekerja.destroy', $pekerja->id) }}" method="POST" 
                                                  onsubmit="return confirm('Yakin ingin menghapus pekerja {{ $pekerja->user->name }}? Status User akan kembali menjadi Customer biasa.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors shadow-sm text-xs font-bold" title="Hapus Status Pekerja">
                                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-briefcase text-4xl mb-4 text-gray-300 dark:text-gray-600"></i>
                                            <p>Belum ada pekerja aktif.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 2: PELAMAR (BELUM VERIFIED) --}}
        <div x-show="tab === 'pelamar'" x-cloak x-transition.opacity.duration.300ms>
            <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-red-100 dark:border-red-900/30">
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border-b border-red-100 dark:border-red-900/30">
                    <h3 class="text-sm font-bold text-red-800 dark:text-red-300 flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Perhatian: Pelamar di bawah ini menunggu persetujuan Anda.
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                        <thead class="bg-gray-50 dark:bg-gray-800/80">
                            <tr>
                                <th class="w-1/4 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Nama Pelamar</th>
                                <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Spesialisasi</th>
                                <th class="w-1/4 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Portofolio</th>
                                <th class="w-1/5 py-4 px-6 text-right text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                            @forelse($pelamar as $pekerja)
                                <tr class="hover:bg-red-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-bold">
                                                {{ substr($pekerja->user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $pekerja->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $pekerja->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="capitalize text-sm font-medium text-gray-700 dark:text-gray-300">{{ $pekerja->spesialisasi }}</span>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        @if($pekerja->portofolio_link)
                                            <a href="{{ $pekerja->portofolio_link }}" target="_blank" class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-800 hover:underline">
                                                <i class="fa-solid fa-link"></i> Buka Link
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Tidak dilampirkan</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            {{-- Tombol TOLAK (Delete) --}}
                                            <form action="{{ route('admin.pekerja.destroy', $pekerja->id) }}" method="POST" 
                                                onsubmit="return confirm('Tolak lamaran ini? Data pelamar akan dihapus dan status kembali jadi Customer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-red-600 hover:bg-red-50 transition shadow-sm" title="Tolak Lamaran">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>

                                            {{-- Tombol TERIMA (Verifikasi) --}}
                                            <form method="POST" action="{{ route('admin.pekerja.verifikasi', $pekerja->id) }}">
                                                @csrf
                                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menerima {{ $pekerja->user->name }} sebagai mitra resmi?')" 
                                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                                                    <i class="fa-solid fa-check mr-2"></i> Terima
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                        <p class="text-sm">Tidak ada pelamar baru yang menunggu verifikasi.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection