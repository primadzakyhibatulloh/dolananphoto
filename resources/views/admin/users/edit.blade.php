@extends('admin.layouts.app')

@section('admin_title', 'Edit Customer')

@section('admin_content')
<div class="max-w-7xl mx-auto py-8">
    
    {{-- Header Section: Judul & Tombol Kembali --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900 dark:text-white">
                <i class="fa-solid fa-user-pen text-primaryGold mr-3"></i> Edit Customer
            </h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Perbarui informasi akun untuk <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $user->name }}</span>.
            </p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none transition-colors">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Error Validation Alert (Global) --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded-xl shadow-md dark:bg-red-900/40 dark:border-red-800 dark:text-red-300">
            <div class="flex items-center gap-3 mb-2">
                <i class="fa-solid fa-circle-exclamation text-xl"></i>
                <span class="font-bold">Terdapat kesalahan input:</span>
            </div>
            <ul class="list-disc list-inside text-sm ml-8">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card (Style Identik dengan Index) --}}
    <div class="bg-white dark:bg-neutralDark rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700/50">
        
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white">Formulir Data Customer</h3>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Kolom Kiri: Data Dasar --}}
                <div class="space-y-6">
                    <h4 class="text-lg font-semibold text-primaryGold border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                        <i class="fa-regular fa-id-card mr-2"></i> Identitas
                    </h4>

                    {{-- Input Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user text-gray-400"></i>
                            </div>
                            <input type="text" name="name" id="name" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors sm:text-sm py-2.5" 
                                value="{{ old('name', $user->name) }}" required>
                        </div>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Email</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" id="email" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors sm:text-sm py-2.5" 
                                value="{{ old('email', $user->email) }}" required>
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Kolom Kanan: Keamanan --}}
                <div class="space-y-6">
                    <h4 class="text-lg font-semibold text-primaryGold border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                        <i class="fa-solid fa-shield-halved mr-2"></i> Keamanan
                    </h4>

                    <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg mb-4 border border-yellow-100 dark:border-yellow-800/30">
                        <p class="text-xs text-yellow-800 dark:text-yellow-400 flex items-start gap-2">
                            <i class="fa-solid fa-circle-info mt-0.5"></i>
                            Biarkan kolom password kosong jika Anda tidak ingin mengubah password user saat ini.
                        </p>
                    </div>

                    {{-- Input Password Baru --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password Baru</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="password" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors sm:text-sm py-2.5" 
                                placeholder="Min. 8 Karakter">
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-check-double text-gray-400"></i>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                class="pl-10 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white shadow-sm focus:border-primaryGold focus:ring focus:ring-primaryGold focus:ring-opacity-50 transition-colors sm:text-sm py-2.5" 
                                placeholder="Ulangi Password Baru">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-10 flex items-center justify-end gap-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primaryGold dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700 transition-all">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-[1.02]">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection