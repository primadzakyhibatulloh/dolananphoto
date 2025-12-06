<nav class="sticky top-0 z-50 backdrop-blur-md shadow-lg transition-colors duration-500
            bg-white/90 border-b border-gray-200
            dark:bg-darkBg/90 dark:border-white/5 dark:shadow-md">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- 1. Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('landing') }}" class="text-3xl font-heading font-bold tracking-widest hover:opacity-80 transition text-primaryGold">
                    PhotoSoed
                </a>
            </div>

            <!-- 2. Menu Desktop -->
            <div class="hidden lg:flex space-x-6 text-base font-body font-medium">
                <a href="{{ route('landing') }}#portofolio" 
                   class="transition duration-300 text-gray-800 hover:text-primaryGold 
                          dark:text-gray-200 dark:hover:text-primaryGold">
                   Portofolio
                </a>
                <a href="{{ route('landing') }}#layanan" 
                   class="transition duration-300 text-gray-800 hover:text-primaryGold 
                          dark:text-gray-200 dark:hover:text-primaryGold">
                   Layanan
                </a>
                <a href="{{ route('landing') }}#tentang" 
                   class="transition duration-300 text-gray-800 hover:text-primaryGold 
                          dark:text-gray-200 dark:hover:text-primaryGold">
                   Tentang Kami
                </a>
                <a href="{{ route('landing') }}#our-team" 
                   class="transition duration-300 text-gray-800 hover:text-primaryGold 
                          dark:text-gray-200 dark:hover:text-primaryGold">
                   Tim Kami
                </a>
                <a href="{{ route('landing') }}#join-team-cta" 
                   class="transition duration-300 text-gray-800 hover:text-primaryGold 
                          dark:text-gray-200 dark:hover:text-primaryGold">
                   Karir
                </a>
            </div>

            <!-- 3. Tombol Kanan (Tema & User) -->
            <div class="hidden lg:flex items-center space-x-6">
                
                <!-- Toggle Theme Button -->
                <button @click="toggleTheme()" 
                        class="p-2 rounded-full border transition-all duration-300 group
                               border-gray-300 hover:bg-gray-100
                               dark:border-gray-600 dark:hover:border-primaryGold dark:hover:bg-white/10">
                    
                    <svg x-show="darkMode" class="w-5 h-5 text-yellow-400 group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <svg x-show="!darkMode" class="w-5 h-5 text-gray-600 group-hover:text-primaryGold transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                @auth
                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" @click.away="open = false" class="relative">
                        <button @click="open = !open" class="flex items-center font-semibold transition duration-300 text-primaryGold hover:text-gray-900 dark:hover:text-white">
                            {{ Auth::user()->name }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" x-cloak 
                             class="absolute right-0 mt-4 py-2 w-48 rounded-xl shadow-2xl transform origin-top-right transition-all border
                                    bg-white border-gray-200
                                    dark:bg-neutralDark dark:border-gray-700">
                            
                            @if (Auth::user()->role == 3)
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-darkBg dark:hover:text-primaryGold">Admin Dashboard</a>
                            @elseif (Auth::user()->role == 2)
                                <a href="{{ route('pekerja.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-darkBg dark:hover:text-primaryGold">Pekerja Dashboard</a>
                            @else
                                <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-darkBg dark:hover:text-primaryGold">Dashboard</a>
                            @endif
                            
                            <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-darkBg">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Guest Links -->
                    <a href="{{ route('login') }}" class="font-semibold transition duration-300 text-gray-600 hover:text-primaryGold dark:text-gray-200 dark:hover:text-primaryGold">Login</a>
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-primaryGold text-darkBg rounded-full text-sm font-bold shadow-goldGlow hover:bg-accentKhaki transition duration-300 transform hover:scale-105">Daftar</a>
                @endauth
            </div>
            
            <!-- 4. Mobile Menu Toggle Button -->
            <div class="lg:hidden flex items-center gap-4">
                <button @click="toggleTheme()" class="p-1">
                    <svg x-show="darkMode" class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg x-show="!darkMode" class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>

                <button @click="mobileMenuOpen = true" class="text-primaryGold focus:outline-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- 5. Mobile Menu Overlay -->
<div x-show="mobileMenuOpen" x-cloak 
     class="fixed inset-0 z-50 backdrop-blur-xl transition-all flex flex-col justify-center items-center
            bg-white/95 dark:bg-darkBg/95"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-90"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-90">
    
    <div class="absolute top-6 right-6">
        <button @click="mobileMenuOpen = false" class="text-primaryGold hover:rotate-90 transition duration-300">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    
    <!-- MENU MOBILE -->
    <div class="flex flex-col items-center space-y-8 text-2xl font-heading font-bold">
        <a href="{{ route('landing') }}#portofolio" @click="mobileMenuOpen = false" class="transition text-gray-800 hover:text-primaryGold dark:text-gray-200 dark:hover:text-primaryGold">Portofolio</a>
        <a href="{{ route('landing') }}#layanan" @click="mobileMenuOpen = false" class="transition text-gray-800 hover:text-primaryGold dark:text-gray-200 dark:hover:text-primaryGold">Layanan</a>
        <a href="{{ route('landing') }}#tentang" @click="mobileMenuOpen = false" class="transition text-gray-800 hover:text-primaryGold dark:text-gray-200 dark:hover:text-primaryGold">Tentang Kami</a>
        <a href="{{ route('landing') }}#our-team" @click="mobileMenuOpen = false" class="transition text-gray-800 hover:text-primaryGold dark:text-gray-200 dark:hover:text-primaryGold">Tim Kami</a>
        <a href="{{ route('landing') }}#join-team-cta" @click="mobileMenuOpen = false" class="transition text-gray-800 hover:text-primaryGold dark:text-gray-200 dark:hover:text-primaryGold">Karir</a>
        
        @auth
            {{-- ✅ PERBAIKAN: Logika Dashboard Mobile disamakan dengan Desktop --}}
            @if (Auth::user()->role == 3)
                <a href="{{ route('admin.dashboard') }}" class="text-primaryGold">Dashboard Admin</a>
            @elseif (Auth::user()->role == 2)
                <a href="{{ route('pekerja.dashboard') }}" class="text-primaryGold">Dashboard Pekerja</a>
            @else
                <a href="{{ route('customer.dashboard') }}" class="text-primaryGold">Dashboard Saya</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="transition text-gray-800 hover:text-primaryGold dark:text-gray-200">Login</a>
            <a href="{{ route('register') }}" class="text-primaryGold">Daftar Sekarang</a>
        @endauth
    </div>
</div>