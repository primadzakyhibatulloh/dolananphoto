@extends('layouts.app')

@section('title', 'Daftar Jadi Mitra PhotoSoed')

@section('content')
    <!-- Background Wrapper -->
    <div class="min-h-screen py-24 px-4 sm:px-6 lg:px-8 flex items-center justify-center relative bg-fixed bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1554048612-387768052bf7?w=1600&q=80');">
        
        <!-- Overlay: Gelap di Dark Mode, Putih di Light Mode -->
        <div class="absolute inset-0 bg-darkBg/90 dark:bg-white/90 transition-colors duration-500"></div>

        <!-- Container Utama -->
        <div class="relative z-10 w-full max-w-6xl">
            
            <!-- Header Judul -->
            <div class="text-center mb-12" data-aos="fade-down">
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-primaryGold mb-4 drop-shadow-lg">
                    Bergabung dengan Tim Kreatif
                </h1>
                <p class="text-gray-300 dark:text-gray-600 text-lg font-body max-w-2xl mx-auto">
                    Tunjukkan bakat fotografi atau makeup artist Anda kepada ribuan klien potensial bersama PhotoSoed.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- KOLOM KIRI: Informasi / Benefit -->
                <div class="lg:col-span-1 space-y-6" data-aos="fade-right">
                    <!-- Kartu Info -->
                    <div class="bg-neutralDark/80 dark:bg-white/80 p-8 rounded-2xl border border-gray-700 dark:border-gray-200 backdrop-blur-md shadow-xl h-full">
                        <h3 class="text-2xl font-heading font-bold text-white dark:text-gray-900 mb-6 border-b border-primaryGold pb-4 inline-block">
                            Kenapa Bergabung?
                        </h3>
                        
                        <ul class="space-y-6 text-gray-300 dark:text-gray-600 font-body">
                            <li class="flex items-start group">
                                <div class="p-2 bg-darkBg dark:bg-gray-100 rounded-lg mr-4 group-hover:text-primaryGold transition-colors">
                                    <svg class="w-6 h-6 text-primaryGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white dark:text-gray-900">Jangkauan Luas</h4>
                                    <p class="text-sm mt-1">Akses langsung ke klien yang mencari jasa profesional tanpa perlu marketing sendiri.</p>
                                </div>
                            </li>
                            
                            <li class="flex items-start group">
                                <div class="p-2 bg-darkBg dark:bg-gray-100 rounded-lg mr-4 group-hover:text-primaryGold transition-colors">
                                    <svg class="w-6 h-6 text-primaryGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white dark:text-gray-900">Fleksibilitas Penuh</h4>
                                    <p class="text-sm mt-1">Anda yang mengatur jadwal. Terima pekerjaan yang sesuai dengan waktu luang Anda.</p>
                                </div>
                            </li>

                            <li class="flex items-start group">
                                <div class="p-2 bg-darkBg dark:bg-gray-100 rounded-lg mr-4 group-hover:text-primaryGold transition-colors">
                                    <svg class="w-6 h-6 text-primaryGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white dark:text-gray-900">Sistem Terpercaya</h4>
                                    <p class="text-sm mt-1">Pembayaran aman dan sistem rating yang membangun reputasi profesional Anda.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- KOLOM KANAN: Form Pendaftaran -->
                <div class="lg:col-span-2" data-aos="fade-left">
                    <div class="bg-neutralDark dark:bg-white p-8 md:p-10 rounded-2xl shadow-goldGlow border border-primaryGold/30 relative overflow-hidden transition-colors duration-500">
                        
                        <!-- Decorative Glow Effect -->
                        <div class="absolute -top-20 -right-20 w-60 h-60 bg-primaryGold/10 rounded-full blur-3xl pointer-events-none"></div>

                        <form method="POST" action="{{ route('register.pekerja.store') }}">
                            @csrf

                            <!-- 1. Spesialisasi -->
                            <div class="mb-8">
                                <label for="spesialisasi" class="block text-sm font-bold text-gray-300 dark:text-gray-700 mb-2 uppercase tracking-wider">
                                    Spesialisasi Profesi
                                </label>
                                <div class="relative group">
                                    <select id="spesialisasi" name="spesialisasi" required 
                                        class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 pr-10 appearance-none transition-all duration-300
                                               focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold focus:shadow-[0_0_10px_rgba(212,175,55,0.3)]
                                               dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900">
                                        <option value="" class="bg-darkBg dark:bg-white">-- Pilih Keahlian --</option>
                                        <option value="fotografer" {{ old('spesialisasi') == 'fotografer' ? 'selected' : '' }} class="bg-darkBg dark:bg-white">Fotografer Profesional</option>
                                        <option value="makeup artist" {{ old('spesialisasi') == 'makeup artist' ? 'selected' : '' }} class="bg-darkBg dark:bg-white">Makeup Artist (MUA)</option>
                                    </select>
                                    <!-- Custom Arrow Icon -->
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 group-hover:text-primaryGold transition-colors">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                                @error('spesialisasi') <span class="text-red-500 text-xs mt-2 block flex items-center"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <!-- 2. Base Rate -->
                                <div>
                                    <label for="base_rate" class="block text-sm font-bold text-gray-300 dark:text-gray-700 mb-2 uppercase tracking-wider">
                                        Tarif Dasar (Per Sesi)
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-primaryGold font-bold">Rp</span>
                                        <input id="base_rate" type="number" name="base_rate" value="{{ old('base_rate') }}" required min="0"
                                            class="w-full rounded-xl bg-darkBg border border-gray-600 text-white pl-12 p-4 transition-all duration-300
                                                   focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold
                                                   dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900" 
                                            placeholder="500.000">
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2 italic">* Tarif awal yang ditampilkan di profil.</p>
                                    @error('base_rate') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- 3. Portofolio Link -->
                                <div>
                                    <label for="portofolio_link" class="block text-sm font-bold text-gray-300 dark:text-gray-700 mb-2 uppercase tracking-wider">
                                        Link Portofolio
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                        </div>
                                        <input id="portofolio_link" type="url" name="portofolio_link" value="{{ old('portofolio_link') }}" 
                                            class="w-full rounded-xl bg-darkBg border border-gray-600 text-white pl-12 p-4 transition-all duration-300
                                                   focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold
                                                   dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900" 
                                            placeholder="https://instagram.com/karyaanda">
                                    </div>
                                    @error('portofolio_link') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- 4. Bio -->
                            <div class="mb-8">
                                <label for="bio" class="block text-sm font-bold text-gray-300 dark:text-gray-700 mb-2 uppercase tracking-wider">
                                    Bio Singkat & Pengalaman
                                </label>
                                <textarea id="bio" name="bio" rows="5" required maxlength="500"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 transition-all duration-300
                                           focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold
                                           dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900" 
                                    placeholder="Ceritakan tentang gaya fotografi/makeup Anda, alat yang digunakan, dan pengalaman kerja sebelumnya...">{{ old('bio') }}</textarea>
                                <div class="flex justify-between mt-2">
                                    @error('bio') <span class="text-red-500 text-xs">{{ $message }}</span> @else <span></span> @enderror
                                    <span class="text-xs text-gray-500">Maks. 500 karakter</span>
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full py-4 rounded-xl font-bold text-lg uppercase tracking-widest shadow-lg transform transition-all duration-300
                                       bg-gradient-to-r from-primaryGold to-[#b89548] text-darkBg 
                                       hover:shadow-goldGlow hover:scale-[1.02] active:scale-95">
                                Kirim Lamaran
                            </button>
                            
                            <p class="text-center text-sm text-gray-500 mt-6 dark:text-gray-400">
                                Dengan mendaftar, Anda menyetujui Syarat & Ketentuan Mitra PhotoSoed.
                            </p>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection