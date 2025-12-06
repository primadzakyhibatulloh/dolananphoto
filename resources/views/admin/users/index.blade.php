@extends('admin.layouts.app')

@section('admin_title', 'Kelola Customer')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">
    
    {{-- Judul Besar --}}
    <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white mb-8">
        <i class="fa-solid fa-users text-primaryGold mr-3"></i> Kelola Customer
    </h1>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-md flex items-center gap-3 dark:bg-green-900/40 dark:border-green-800 dark:text-green-300">
            <i class="fa-solid fa-circle-check text-xl text-green-600 dark:text-green-400"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Card Tabel (Mewah dan Dual-Mode) --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Daftar Customer PhotoSoed</h3>
            <span class="text-sm text-gray-500 dark:text-gray-400">Total: {{ $customers->count() }} User</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                
                {{-- Header Tabel --}}
                <thead class="bg-gray-100 dark:bg-gray-800/80">
                    <tr>
                        <th class="w-1/4 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Nama Customer</th>
                        <th class="w-1/4 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Email</th>
                        <th class="w-1/5 py-4 px-6 text-left text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Bergabung Sejak</th>
                        <th class="w-1/6 py-4 px-6 text-right text-xs font-bold text-gray-600 dark:text-primaryGold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                
                {{-- Body Tabel --}}
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-neutralDark">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors duration-200">
                            
                            {{-- Nama & Avatar --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-primaryGold/20 flex items-center justify-center text-primaryGold font-bold text-lg border border-primaryGold/30">
                                            {{ substr($customer->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $customer->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">ID: #{{ $customer->id }}</div>
                                    </div>
                                </div>
                            </td>
                            
                            {{-- Email --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                {{ $customer->email }}
                            </td>
                            
                            {{-- Tanggal Bergabung --}}
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar text-gray-400"></i>
                                    {{ $customer->created_at->format('d M Y') }}
                                </div>
                            </td>
                            
                            {{-- Aksi --}}
                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm space-x-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.users.edit', $customer->id) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors shadow-md">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.users.destroy', $customer->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus customer {{ $customer->name }}? Data booking terkait mungkin akan terpengaruh.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors shadow-md">
                                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-users-slash text-5xl mb-4 text-gray-300 dark:text-gray-700"></i>
                                    <p class="text-lg font-medium">Tidak ada data customer.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination (Jika menggunakan paginate di controller) --}}
        @if(method_exists($customers, 'links'))
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection