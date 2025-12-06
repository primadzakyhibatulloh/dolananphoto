<!DOCTYPE html>
<html lang="id" 
      x-data="{ 
          darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && true),
          sidebarOpen: window.innerWidth >= 1024,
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
    
    <title>@yield('admin_title', 'Admin Panel')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- CDN FontAwesome 6 (Terbaru) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" xintegrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <style>[x-cloak] { display: none !important; }</style>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-body antialiased bg-gray-100 text-gray-900 dark:bg-darkBg dark:text-gray-100 transition-colors duration-500">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-neutralDark border-r border-gray-700 transition-transform duration-300 transform lg:static lg:translate-x-0"
               :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
               x-cloak>
            
            <div class="flex items-center justify-center h-20 border-b border-gray-700 bg-neutralDark">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-heading font-bold text-primaryGold tracking-wider">
                    AdminSoed
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                @php
                    $menus = [
                        ['route' => 'admin.dashboard', 'icon' => 'fa-solid fa-gauge-high', 'label' => 'Dashboard'],
                        ['route' => 'admin.bookings.index', 'icon' => 'fa-solid fa-calendar-days', 'label' => 'Booking'],
                        ['route' => 'admin.layanans.index', 'icon' => 'fa-solid fa-list-check', 'label' => 'Layanan'],
                        ['route' => 'admin.kategori-foto.index', 'icon' => 'fa-solid fa-tags', 'label' => 'Kategori Foto'], // ✅ BARU
                        ['route' => 'admin.galeri.index', 'icon' => 'fa-solid fa-images', 'label' => 'Galeri Foto'], // ✅ BARU
                        ['route' => 'admin.users.index', 'icon' => 'fa-solid fa-users', 'label' => 'Customer'],
                        ['route' => 'admin.pekerja.index', 'icon' => 'fa-solid fa-camera', 'label' => 'Pekerja'],
                        ['route' => 'admin.vouchers.index', 'icon' => 'fa-solid fa-ticket', 'label' => 'Voucher'],
                        ['route' => 'admin.payments.index', 'icon' => 'fa-solid fa-credit-card', 'label' => 'Payments'],
                        ['route' => 'admin.feedback.index', 'icon' => 'fa-solid fa-star', 'label' => 'Feedback'],
                    ];
                @endphp

                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}"
                       class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 group
                             {{ request()->routeIs($menu['route'].'*') ? 'bg-primaryGold text-darkBg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                        <i class="{{ $menu['icon'] }} w-5 h-5 mr-3 text-lg {{ request()->routeIs($menu['route'].'*') ? 'text-darkBg' : 'text-gray-500 group-hover:text-primaryGold' }}"></i>
                        <span class="font-medium">{{ $menu['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-gray-700 bg-neutralDark">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-5 h-5 mr-3 text-lg"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="flex items-center justify-between px-6 py-4 bg-white dark:bg-neutralDark border-b border-gray-200 dark:border-gray-700 shadow-sm transition-colors duration-500">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>

                <div class="hidden lg:block">
                    <h2 class="text-xl font-heading font-bold text-gray-800 dark:text-gray-200">@yield('admin_title')</h2>
                </div>

                <div class="flex items-center space-x-4">
                    <button @click="toggleTheme()" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i x-show="!darkMode" class="fa-solid fa-sun text-yellow-500 text-lg"></i>
                        <i x-show="darkMode" class="fa-solid fa-moon text-gray-300 text-lg"></i>
                    </button>

                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-full bg-primaryGold flex items-center justify-center text-darkBg font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 hidden md:block">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 dark:bg-darkBg p-6 transition-colors duration-500">
                @yield('admin_content')
            </main>
        </div>

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 z-40 bg-black opacity-50 lg:hidden"></div>
    </div>
</body>
</html>