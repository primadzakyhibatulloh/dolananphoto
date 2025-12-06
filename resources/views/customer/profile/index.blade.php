@extends('layouts.app')

@section('title', 'Profil Saya | PhotoSoed')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-darkBg py-12 transition-colors duration-500">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 text-center md:text-left" data-aos="fade-down">
            <h1 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 dark:text-primaryGold">
                Pengaturan Profil
            </h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Kelola informasi akun Anda di sini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: Foto & Status -->
            <div class="md:col-span-1 space-y-6">
                <!-- Card Foto -->
                <div class="bg-white dark:bg-neutralDark p-6 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 text-center" data-aos="fade-up">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="w-full h-full rounded-full bg-primaryGold/20 flex items-center justify-center text-3xl font-bold text-primaryGold overflow-hidden">
                            @if(Auth::user()->pekerja && Auth::user()->pekerja->foto_profil)
                                <img src="{{ asset('storage/' . Auth::user()->pekerja->foto_profil) }}" alt="Foto Profil" class="w-full h-full object-cover">
                            @else
                                {{ substr(Auth::user()->name, 0, 1) }}
                            @endif
                        </div>
                        @if($is_pekerja)
                            <div class="absolute bottom-0 right-0 bg-blue-500 text-white p-1.5 rounded-full border-2 border-white dark:border-darkBg" title="Akun Terverifikasi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                        @endif
                    </div>
                    
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ Auth::user()->email }}</p>
                    
                    @if($is_pekerja)
                        <span class="inline-block px-4 py-1.5 bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 text-xs font-bold rounded-full uppercase">
                            Mitra {{ ucfirst($pekerja->spesialisasi) }}
                        </span>
                    @else
                        <span class="inline-block px-4 py-1.5 bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 text-xs font-bold rounded-full uppercase">
                            Customer Member
                        </span>
                    @endif
                </div>

                <!-- Card Navigasi / Info Tambahan -->
                <div class="bg-gradient-to-br from-primaryGold to-[#b89548] p-6 rounded-3xl shadow-lg text-darkBg" data-aos="fade-up" data-aos-delay="100">
                    <h4 class="font-bold text-lg mb-2">Butuh Bantuan?</h4>
                    <p class="text-sm mb-4 opacity-90">Jika Anda mengalami kendala teknis, silakan hubungi admin.</p>
                    <button class="w-full py-2 bg-darkBg/10 hover:bg-darkBg/20 rounded-lg font-bold text-sm transition-colors">
                        Hubungi Support
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: Form Edit -->
            <div class="md:col-span-2">
                <div class="bg-white dark:bg-neutralDark p-8 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700" data-aos="fade-up" data-aos-delay="200">
                    
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Edit Informasi Pribadi</h2>
                    </div>

                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('customer.profile.update') }}" method="POST">
                        @csrf
                        
                        <div class="space-y-6">
                            <!-- Input Nama -->
                            <div>
                                <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required
                                    class="w-full px-5 py-3 rounded-xl bg-gray-50 dark:bg-darkBg border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-primaryGold focus:border-transparent transition-all">
                            </div>

                            <!-- Input Email -->
                            <div>
                                <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Alamat Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required
                                    class="w-full px-5 py-3 rounded-xl bg-gray-50 dark:bg-darkBg border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-primaryGold focus:border-transparent transition-all">
                            </div>

                            <!-- Bagian Ganti Password (Opsional) -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-2">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Ganti Password</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Biarkan kosong jika tidak ingin mengubah password.</p>
                                
                                <div class="space-y-4">
                                    <!-- Password Baru -->
                                    <div>
                                        <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Password Baru</label>
                                        <input type="password" name="password" id="password" autocomplete="new-password"
                                            class="w-full px-5 py-3 rounded-xl bg-gray-50 dark:bg-darkBg border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-primaryGold focus:border-transparent transition-all placeholder-gray-400"
                                            placeholder="Minimal 8 karakter">
                                    </div>
                                    
                                    <!-- Konfirmasi Password -->
                                    <div>
                                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                                            class="w-full px-5 py-3 rounded-xl bg-gray-50 dark:bg-darkBg border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-primaryGold focus:border-transparent transition-all placeholder-gray-400"
                                            placeholder="Ulangi password baru">
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Simpan -->
                            <div class="pt-4 flex items-center justify-end gap-4">
                                <a href="{{ route('customer.dashboard') }}" class="px-6 py-3 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white font-bold transition-colors">
                                    Batal
                                </a>
                                <button type="submit" class="px-8 py-3 bg-primaryGold text-darkBg font-bold rounded-xl shadow-goldGlow hover:scale-105 transition-transform uppercase tracking-wider">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Bagian Khusus Pelamar / Mitra -->
                @if(!$is_pekerja)
                    <div class="mt-8 bg-gray-900 dark:bg-black p-8 rounded-3xl shadow-2xl relative overflow-hidden group" data-aos="fade-up" data-aos-delay="300">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primaryGold/10 rounded-full blur-3xl -mr-20 -mt-20 group-hover:bg-primaryGold/20 transition-colors duration-500"></div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                            <div>
                                <h3 class="text-xl font-heading font-bold text-white mb-2">Tertarik Menjadi Mitra?</h3>
                                <p class="text-gray-400 text-sm max-w-md">Bergabunglah dengan tim fotografer & MUA kami. Dapatkan penghasilan tambahan dengan jadwal fleksibel.</p>
                            </div>
                            <a href="{{ route('register.pekerja.form') }}" class="px-6 py-3 bg-white text-darkBg font-bold rounded-xl hover:bg-primaryGold transition-colors shadow-lg whitespace-nowrap">
                                Daftar Mitra Sekarang
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection