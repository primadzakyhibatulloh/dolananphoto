<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ 
          darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && true),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
              } else {
                  document.documentElement.classList.remove('dark');
              }
          }
      }" 
      x-init="$watch('darkMode', val => val ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')); 
              if(darkMode) document.documentElement.classList.add('dark');"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'PhotoSoed | Fotografi Eksklusif')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- AOS CSS & Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- 🚨 STYLE INI WAJIB UNTUK MENCEGAH LAYAR PUTIH / MENU BOCOR -->
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- Alpine.js (Di-load di Head agar interaksi cepat siap) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 font-body antialiased transition-colors duration-500 
             dark:bg-darkBg dark:text-gray-100"
      x-data="{ mobileMenuOpen: false }"> 

    @include('components._navbar')
    
    <!-- Area Notifikasi Global -->
    <div class="fixed top-24 right-5 z-50 w-full max-w-sm" x-cloak>
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="mb-4 bg-green-600 text-white px-6 py-4 rounded-lg shadow-xl border-l-4 border-green-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-white">&times;</button>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="mb-4 bg-red-600 text-white px-6 py-4 rounded-lg shadow-xl border-l-4 border-red-800 flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="text-white">&times;</button>
            </div>
        @endif
    </div>

    <!-- Konten Utama -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('components._footer')

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800, offset: 50 });
    </script>
    
    @stack('scripts')
</body>
</html>