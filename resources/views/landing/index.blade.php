@extends('layouts.app')

@section('title', 'PhotoSoed | Masterpiece Fotografi')

@section('content')

    <!-- ============================================ -->
    <!-- 1. HERO SECTION (CINEMATIC & LUXURY) -->
    <!-- ============================================ -->
    <section class="relative h-screen flex items-center justify-center bg-fixed bg-cover bg-center overflow-hidden" 
             style="background-image: url('/img/wisuda.jpeg');">
        
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900/80 via-transparent to-gray-50 
                     dark:from-darkBg/90 dark:via-darkBg/60 dark:to-darkBg transition-colors duration-700"></div>
        
        <div class="relative z-10 text-center px-4 max-w-6xl mx-auto mt-16" data-aos="zoom-out" data-aos-duration="1200">
            
            <div class="inline-block mb-6 animate-fade-in-up">
                <span class="py-2 px-6 rounded-full border border-primaryGold/50 bg-primaryGold/10 backdrop-blur-md text-primaryGold text-sm md:text-base font-body tracking-[0.3em] uppercase shadow-lg">
                    Est. 2024 • Professional Studio
                </span>
            </div>
            
            <h1 class="text-6xl md:text-8xl lg:text-9xl font-heading font-bold mb-6 leading-tight tracking-tighter transition-colors duration-500 drop-shadow-2xl
                        text-white dark:text-white">
                    Abadikan <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primaryGold via-[#ffd700] to-primaryGold bg-300% animate-gradient filter drop-shadow-lg">
                        Mahakarya
                    </span>
                </h1>
            
            <p class="text-xl md:text-3xl font-body font-light mb-12 max-w-4xl mx-auto transition-colors duration-500
                         text-gray-200 dark:text-gray-300 drop-shadow-md leading-relaxed">
                    Lebih dari sekadar foto. Kami menangkap emosi, elegansi, dan cerita Anda dalam setiap bidikan lensa.
                </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="#booking-section" 
                   class="group relative px-12 py-5 bg-primaryGold text-darkBg font-bold rounded-full shadow-[0_0_20px_rgba(212,175,55,0.5)] 
                          hover:shadow-[0_0_40px_rgba(212,175,55,0.8)] hover:scale-105 transition-all duration-300 uppercase tracking-widest overflow-hidden">
                    <span class="relative z-10">Mulai Sesi Anda</span>
                    <div class="absolute inset-0 h-full w-full scale-0 rounded-full transition-all duration-300 group-hover:scale-100 group-hover:bg-white/20"></div>
                </a>
                <a href="#portofolio" 
                   class="px-12 py-5 border border-white/30 text-white rounded-full hover:bg-white hover:text-darkBg 
                          dark:border-gray-500 dark:text-white dark:hover:bg-white dark:hover:text-darkBg 
                          transition-all duration-300 uppercase tracking-widest backdrop-blur-sm font-semibold">
                    Lihat Galeri
                </a>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <div class="w-[1px] h-20 bg-gradient-to-b from-transparent via-primaryGold to-transparent mx-auto"></div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- 2. STATISTIK & TRUST -->
    <!-- ============================================ -->
 <section class="py-16 bg-white dark:bg-darkBg border-b border-gray-200 dark:border-neutralDark transition-colors duration-500 relative z-20 -mt-4 rounded-t-[3rem]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-gray-200 dark:divide-gray-800">
            <div data-aos="fade-up" data-aos-delay="0">
                <h3 class="text-4xl md:text-5xl font-heading font-bold text-primaryGold mb-2">100+</h3>
                <p class="text-sm text-gray-500 uppercase tracking-wider font-bold">FOTO WISUDA</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-4xl md:text-5xl font-heading font-bold text-primaryGold mb-2">2 TAHUN</h3>
                <p class="text-sm text-gray-500 uppercase tracking-wider font-bold">BEROPERASI</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-4xl md:text-5xl font-heading font-bold text-primaryGold mb-2">22+</h3>
                <p class="text-sm text-gray-500 uppercase tracking-wider font-bold">WEDDING DOCUMENTATION</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-4xl md:text-5xl font-heading font-bold text-primaryGold mb-2">99%</h3>
                <p class="text-sm text-gray-500 uppercase tracking-wider font-bold">RATING KLIEN</p>
            </div>
        </div>
    </div>
</section>

    <!-- ============================================ -->
    <!-- 3. PORTFOLIO GRID -->
    <!-- ============================================ -->
    <section id="portofolio" class="py-24 transition-colors duration-500 bg-gray-50 dark:bg-darkBg relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full opacity-[0.03] pointer-events-none bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] dark:invert"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
<div class="text-center mb-20" data-aos="fade-up">
<span class="text-primaryGold font-bold tracking-widest uppercase text-sm mb-2 block">Portfolio</span>
<h2 class="text-5xl md:text-7xl font-heading font-bold mb-6 transition-colors text-gray-900 dark:text-white">
Galeri <span class="text-primaryGold italic relative">
Eksklusif
<svg class="absolute w-full h-3 -bottom-1 left-0 text-primaryGold opacity-40" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="2" fill="none" /></svg>
</span>
</h2>
<p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto text-lg">Koleksi momen terbaik yang telah kami abadikan dengan sentuhan artistik.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 auto-rows-[350px]">
@php
// ✅ PERBAIKAN: Menggunakan helper asset() untuk menunjuk ke public/img/
// DESKRIPSI DISESUAIKAN UNTUK TEMA WISUDA/PENCAPAIAN
$portfolio = [
['src' => 'img/image5.png', 'col' => 'md:col-span-2', 'row' => 'md:row-span-2', 'title' => 'The Graduation Day', 'desc' => 'Momen Kelulusan'],
['src' => 'img/image6.png', 'col' => 'md:col-span-1', 'row' => 'md:row-span-1', 'title' => 'Journey&#39;s End', 'desc' => 'Potret Personal'],
['src' => 'img/image7.png', 'col' => 'md:col-span-1', 'row' => 'md:row-span-1', 'title' => 'Dreams Achieved', 'desc' => 'Studio Akademik'],
['src' => 'img/image8.png', 'col' => 'md:col-span-1', 'row' => 'md:row-span-2', 'title' => 'Formal Portrait', 'desc' => 'Latar Profesional'],
['src' => 'img/image20.png', 'col' => 'md:col-span-2', 'row' => 'md:row-span-1', 'title' => 'Family Celebration', 'desc' => 'Perayaan Keluarga'],
];
@endphp

@foreach ($portfolio as $index => $item)
    <div class="group relative overflow-hidden rounded-3xl shadow-2xl cursor-pointer border transition-all duration-500
                 border-white dark:border-neutralDark hover:shadow-goldGlow {{ $item['col'] }} {{ $item['row'] }}"
         data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
        
        {{-- ✅ PERBAIKAN: Menggunakan helper asset() --}}
        <img src="{{ asset($item['src']) }}" 
             alt="{{ $item['title'] }}" 
             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0">
        
        <!-- Overlay Hover -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-10 transform translate-y-4 group-hover:translate-y-0">
            <span class="text-primaryGold text-sm uppercase tracking-widest mb-2 font-bold">{{ $item['desc'] }}</span>
            <h3 class="text-3xl font-heading text-white">{{ $item['title'] }}</h3>
            <div class="w-12 h-1 bg-primaryGold mt-4 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
        </div>
    </div>
@endforeach


</div>

<div class="text-center mt-16">
<a href="#" class="inline-block px-10 py-4 border-2 border-gray-300 text-gray-600 rounded-full hover:border-primaryGold hover:text-primaryGold
dark:border-gray-600 dark:text-gray-300 dark:hover:border-primaryGold dark:hover:text-primaryGold
transition-all duration-300 uppercase tracking-widest font-bold">
Lihat Semua Karya
</a>
</div>

</div>
    </section>

    <!-- 4. SERVICES -->
    <section id="layanan" class="py-32 transition-colors duration-500 bg-white dark:bg-neutralDark relative">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-gray-50 to-transparent dark:from-darkBg/50 opacity-50 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-20">
                <div data-aos="fade-right" class="max-w-2xl">
                    <span class="text-primaryGold font-bold tracking-widest uppercase text-sm mb-2 block">Our Services</span>
                    <h2 class="text-5xl md:text-6xl font-heading font-bold mb-6 transition-colors text-gray-900 dark:text-white">
                        Layanan <span class="text-primaryGold">Premium</span>
                    </h2>
                    <p class="font-body text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                        Setiap paket dirancang dengan detail sempurna untuk memenuhi kebutuhan momen berharga Anda.
                    </p>
                </div>
                <!-- Navigasi -->
                <div class="flex gap-4 mt-8 md:mt-0" data-aos="fade-left">
                    <button class="swiper-button-prev-custom w-14 h-14 rounded-full border transition-all flex items-center justify-center border-gray-300 text-gray-600 hover:bg-primaryGold hover:text-white hover:border-primaryGold dark:border-gray-600 dark:text-white dark:hover:bg-primaryGold dark:hover:text-darkBg">
                        &larr;
                    </button>
                    <button class="swiper-button-next-custom w-14 h-14 rounded-full border transition-all flex items-center justify-center border-gray-300 text-gray-600 hover:bg-primaryGold hover:text-white hover:border-primaryGold dark:border-gray-600 dark:text-white dark:hover:bg-primaryGold dark:hover:text-darkBg">
                        &rarr;
                    </button>
                </div>
            </div>
            
            <div class="swiper mySwiper" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper py-10">
                    @php
                        $layanans = [
                            ['icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z', 'title' => 'Wedding & Prewed', 'price' => '3.5jt'],
                            ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Family Portrait', 'price' => '1.5jt'],
                            ['icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'title' => 'Graduation', 'price' => '750rb'],
                            ['icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'title' => 'Video Cinematic', 'price' => '2.5jt'],
                            ['icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Product Photo', 'price' => '500rb'],
                        ];
                    @endphp

                    @foreach ($layanans as $svc)
                        <div class="swiper-slide h-auto">
                            <div class="h-full p-10 rounded-3xl border relative overflow-hidden group transition-all duration-500
                                        bg-white border-gray-100 hover:shadow-2xl hover:-translate-y-2
                                        dark:bg-darkBg dark:border-gray-700 dark:hover:shadow-goldGlow dark:hover:border-primaryGold/30">
                                
                                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform duration-500 shadow-lg
                                            bg-gray-50 text-gray-900
                                            dark:bg-neutralDark dark:text-primaryGold">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $svc['icon'] }}"></path></svg>
                                </div>

                                <h3 class="text-2xl font-heading font-bold mb-3 group-hover:text-primaryGold transition-colors text-gray-900 dark:text-white">
                                    {{ $svc['title'] }}
                                </h3>
                                <p class="text-base mb-8 font-body text-gray-600 dark:text-gray-400 line-clamp-2">
                                    Layanan profesional dengan hasil terbaik, mulai dari <span class="text-primaryGold font-semibold">{{ $svc['price'] }}</span>.
                                </p>
                                
                                <a href="{{ route('customer.booking.create') }}" class="inline-flex items-center text-sm font-bold uppercase tracking-widest transition-all group-hover:gap-3 text-gray-900 hover:text-primaryGold dark:text-white dark:hover:text-primaryGold">
                                    Booking Sekarang <span class="ml-2 text-primaryGold">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 5. BOOKING CTA -->
    <section id="booking-section" class="py-40 bg-fixed bg-cover bg-center relative" 
             style="background-image: url('https://images.unsplash.com/photo-1554048612-387768052bf7?w=1600&q=80');">
        <div class="absolute inset-0 bg-black/50 dark:bg-darkBg/80 transition-colors duration-500 backdrop-blur-[2px]"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-6xl md:text-8xl font-heading font-bold mb-8 text-white drop-shadow-2xl">Wujudkan Visi Anda</h2>
            <p class="text-2xl mb-12 font-body font-light text-gray-200 max-w-2xl mx-auto leading-relaxed">
                Jadwal kami terisi dengan cepat. Amankan tanggal Anda sekarang.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                @auth
                    <a href="{{ route('customer.booking.create') }}" class="inline-block px-14 py-5 bg-gradient-to-r from-primaryGold to-[#b89548] text-darkBg font-bold text-xl rounded-full shadow-goldGlow hover:scale-105 transition-all duration-300 uppercase tracking-widest">
                        Buat Pesanan Baru
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-12 py-5 bg-primaryGold text-darkBg font-bold text-lg rounded-full hover:bg-white hover:text-primaryGold transition-all duration-300 uppercase tracking-wider shadow-xl">
                        Login Member
                    </a>
                    <a href="{{ route('register') }}" class="px-12 py-5 border-2 border-white text-white font-bold text-lg rounded-full hover:bg-white hover:text-darkBg transition-all duration-300 uppercase tracking-wider backdrop-blur-sm">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- 6. TENTANG KAMI + VISI MISI -->
    <section id="tentang" class="py-32 transition-colors duration-500 bg-gray-50 dark:bg-darkBg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center mb-24">
                <div data-aos="fade-right" class="order-2 lg:order-1 relative">
                    <div class="absolute -top-6 -left-6 w-full h-full border-4 border-primaryGold/30 rounded-3xl"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                       <img src="/img/image16.png" alt="Studio" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-700">
                        <div class="absolute bottom-8 right-8 bg-primaryGold p-6 rounded-2xl text-center shadow-xl text-darkBg">
                            <span class="block text-4xl font-bold font-heading">2+</span>
                            <span class="text-sm font-bold uppercase tracking-wider">Tahun<br>BerKarya</span>
                        </div>
                    </div>
                </div>

              <div class="order-1 lg:order-2" data-aos="fade-left">
    <span class="text-primaryGold font-bold tracking-widest uppercase text-sm mb-2 block">Tentang Kami</span>
    <h2 class="text-5xl md:text-6xl font-heading font-bold mb-8 text-gray-900 dark:text-white leading-tight">
        Menyimpan Momen <br> <span class="italic text-primaryGold">Kelulusan Abadi</span>
    </h2>
    <p class="text-lg mb-8 leading-relaxed font-body text-gray-600 dark:text-gray-400">
        Kami hadir untuk mengabadikan pencapaian terpenting dalam hidup Anda, mulai dari langkah awal hingga momen wisuda yang penuh makna. 
        Setiap foto kami jamin membawa kembali rasa bangga dan kebahagiaan hari itu.
    </p>
    <div class="flex gap-12 border-t border-gray-200 dark:border-gray-700 pt-8">
        <div>
            <h3 class="text-4xl font-heading font-bold text-gray-900 dark:text-white mb-1">100+</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">Foto Wisuda</p>
        </div>
        <div>
            <h3 class="text-4xl font-heading font-bold text-gray-900 dark:text-white mb-1">22+</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">Dokumentasi Pernikahan</p>
        </div>
        <div>
            <h3 class="text-4xl font-heading font-bold text-gray-900 dark:text-white mb-1">99%</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">Rating Klien</p>
        </div>
    </div>
</div>
            </div>

            <!-- Visi & Misi Grid -->
            <div id="visi-misi" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div data-aos="fade-up" data-aos-delay="100" 
                     class="p-10 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 hover:-translate-y-2 transition-transform duration-300
                            bg-white dark:bg-neutralDark">
                    <div class="w-12 h-12 bg-primaryGold/20 rounded-full flex items-center justify-center text-primaryGold mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-heading font-bold mb-4 text-gray-900 dark:text-white">Visi Kami</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed">
                        Menjadi studio fotografi terdepan yang diakui secara global dalam menciptakan mahakarya visual penuh emosi, keanggunan, dan cerita abadi bagi setiap generasi.
                    </p>
                </div>
                <div data-aos="fade-up" data-aos-delay="200" 
                     class="p-10 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 hover:-translate-y-2 transition-transform duration-300
                            bg-white dark:bg-neutralDark">
                    <div class="w-12 h-12 bg-primaryGold/20 rounded-full flex items-center justify-center text-primaryGold mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-heading font-bold mb-4 text-gray-900 dark:text-white">Misi Kami</h3>
                    <ul class="space-y-4 text-gray-600 dark:text-gray-400 text-lg">
                        <li class="flex items-start"><span class="text-primaryGold mr-3">✦</span> Memberikan layanan personalisasi premium.</li>
                        <li class="flex items-start"><span class="text-primaryGold mr-3">✦</span> Menjunjung standar kualitas dan etika tertinggi.</li>
                        <li class="flex items-start"><span class="text-primaryGold mr-3">✦</span> Terus berinovasi dengan teknologi visual terbaru.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. OUR TEAM (SECTION BARU) -->
    <section id="our-team" class="py-24 transition-colors duration-500 bg-white dark:bg-neutralDark border-t border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20" data-aos="fade-up">
            <span class="text-primaryGold font-bold tracking-widest uppercase text-sm mb-2 block">The Creators</span>
            <h2 class="text-5xl font-heading font-bold text-gray-900 dark:text-white">Tim Kreatif</h2>
            <div class="w-24 h-1 bg-primaryGold mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @php
                $team = [
                    // 1. Hidayatul Mangunah (Menggunakan /img/una.jpg)
                    ['name' => 'Hidayatul Mangunah', 'role' => 'Chief Photographer', 'img' => '/img/una.jpg'], 
                    
                    // 2. Alya Luthfi Kharimah (Menggunakan /img/alya.jpg)
                    ['name' => 'Alya Luthfi Kharimah', 'role' => 'Head MUA & Stylist', 'img' => '/img/alya.jpg'], 
                    
                    // 3. Irfan Romadhon W (Menggunakan /img/irfan.jpg)
                    ['name' => 'Irfan Romadhon W', 'role' => 'Lead Editor & Retoucher', 'img' => '/img/irfan.jpg'], 
                    
                    // 4. Prima Dzaky H (Menggunakan /img/prima.jpg)
                    ['name' => 'Prima Dzaky H', 'role' => 'Client Relations Manager', 'img' => '/img/prima.jpg'], 
                ];
            @endphp

            @foreach ($team as $member)
                <div class="text-center group" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative w-full aspect-[3/4] overflow-hidden rounded-2xl mb-6 shadow-lg transition-all duration-500
                                border-4 border-transparent group-hover:border-primaryGold group-hover:shadow-goldGlow">
                        <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 transform group-hover:scale-110">
                    </div>
                    <h3 class="text-2xl font-heading font-bold group-hover:text-primaryGold transition-colors text-gray-900 dark:text-white">
                        {{ $member['name'] }}
                    </h3>
                    <p class="text-sm uppercase tracking-widest font-bold mt-1 text-gray-500 dark:text-gray-500">{{ $member['role'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
    
    <!-- 8. JOIN TEAM CTA -->
    <section id="join-team-cta" class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 transition-colors duration-500 bg-gray-100 dark:bg-darkBg"></div>
        <div class="absolute inset-0 opacity-5 pointer-events-none bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] dark:invert"></div>
        
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="rounded-[3rem] p-12 md:p-20 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-12 border transition-colors duration-500
                        bg-white border-gray-200 dark:bg-neutralDark dark:border-gray-700" 
                 data-aos="fade-up">
                
                <div class="md:w-2/3">
                    <h2 class="text-4xl md:text-5xl font-heading font-bold mb-6 text-gray-900 dark:text-white">
                        Talenta Kreatif? <br><span class="text-primaryGold">Bergabunglah Bersama Kami.</span>
                    </h2>
                    <p class="text-xl font-body mb-8 leading-relaxed text-gray-600 dark:text-gray-400">
                        Bergabunglah dengan tim elit PhotoSoed. Dapatkan akses ke klien eksklusif dan tingkatkan karir Anda.
                    </p>
                    <div class="flex gap-4">
                        <span class="px-4 py-2 bg-gray-100 dark:bg-gray-800 rounded-lg text-sm font-bold text-gray-600 dark:text-gray-300">Flexible Hours</span>
                        <span class="px-4 py-2 bg-gray-100 dark:bg-gray-800 rounded-lg text-sm font-bold text-gray-600 dark:text-gray-300">High Commission</span>
                    </div>
                </div>

                <div class="md:w-1/3 text-center">
                    @auth
                        @if(Auth::user()->role == 1)
                            <a href="{{ route('register.pekerja.form') }}" 
                               class="inline-block w-full px-10 py-5 border-2 border-primaryGold text-primaryGold font-bold text-xl rounded-2xl hover:bg-primaryGold hover:text-darkBg transition-all duration-300 shadow-lg">
                                Gabung Mitra
                            </a>
                        @elseif(Auth::user()->role == 2)
                            <a href="{{ route('pekerja.dashboard') }}" class="inline-block w-full px-10 py-5 bg-gray-800 text-white font-bold rounded-2xl hover:bg-gray-700 transition-all">
                                Lihat Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" 
                           class="inline-block w-full px-10 py-5 bg-primaryGold text-darkBg font-bold text-xl rounded-2xl hover:bg-accentKhaki hover:scale-105 transition-all duration-300 shadow-goldGlow">
                           Gabung Tim
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 40,
            loop: true,
            speed: 1000,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next-custom',
                prevEl: '.swiper-button-prev-custom',
            },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 20 },
                1024: { slidesPerView: 3, spaceBetween: 40 },
            }
        });
    });
</script>
@endpush