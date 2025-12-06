@extends('layouts.guest_app')

@section('title', 'Login PhotoSoed')

@section('content')
    <!-- Container Utama dengan Background Image -->
    <div class="min-h-screen flex items-center justify-center p-6 bg-cover bg-center bg-fixed relative" 
         style="background-image: url('https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=1600&q=80');">
        
        <!-- Overlay -->
        <div class="absolute inset-0 transition-colors duration-500 backdrop-blur-[3px]
                    bg-white/30 dark:bg-black/70"></div>

        <!-- KARTU LOGIN -->
        <div class="relative z-10 w-full max-w-md p-8 sm:p-10 rounded-2xl shadow-2xl transform transition-all duration-300
                    bg-white border border-gray-200
                    dark:bg-[#1a1a1a] dark:border-primaryGold/30 dark:shadow-[0_0_40px_rgba(212,175,55,0.15)]" 
             data-aos="zoom-in">
            
            <!-- Header Kartu -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-heading font-bold mb-2 tracking-tight transition-colors
                           text-gray-900 dark:text-primaryGold">
                    Selamat Datang
                </h2>
                <p class="text-sm font-body text-gray-500 dark:text-gray-400">
                    Masuk untuk mengelola pesanan Anda
                </p>
                <!-- Garis Hiasan -->
                <div class="w-12 h-1 bg-primaryGold mx-auto mt-4 rounded-full"></div>
            </div>

            <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
                @csrf

                <!-- Input Email dengan Ikon -->
                <div class="mb-5 relative">
                    <label for="email" class="block text-xs font-bold mb-2 uppercase tracking-widest transition-colors
                                              text-gray-500 dark:text-gray-300">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <!-- Ikon Email -->
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                            class="w-full pl-10 pr-4 py-3 rounded-lg border-2 transition-all duration-300 outline-none
                                   bg-gray-50 border-gray-200 text-gray-900 focus:border-primaryGold focus:bg-white
                                   dark:bg-[#0a0a0a] dark:border-gray-700 dark:text-white dark:focus:border-primaryGold dark:focus:shadow-[0_0_10px_rgba(212,175,55,0.2)] dark:focus:bg-[#0a0a0a]" 
                            placeholder="nama@email.com">
                    </div>
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Input Password dengan Ikon & Show/Hide -->
                <div class="mb-6 relative">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-bold uppercase tracking-widest transition-colors
                                                     text-gray-500 dark:text-gray-300">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-gray-400 hover:text-primaryGold transition-colors">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <!-- Ikon Kunci -->
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required 
                            class="w-full pl-10 pr-10 py-3 rounded-lg border-2 transition-all duration-300 outline-none
                                   bg-gray-50 border-gray-200 text-gray-900 focus:border-primaryGold focus:bg-white
                                   dark:bg-[#0a0a0a] dark:border-gray-700 dark:text-white dark:focus:border-primaryGold dark:focus:shadow-[0_0_10px_rgba(212,175,55,0.2)] dark:focus:bg-[#0a0a0a]" 
                            placeholder="••••••••">
                        
                        <!-- Tombol Show/Hide Password -->
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-primaryGold focus:outline-none transition-colors">
                            <!-- Icon Eye (Show) -->
                            <svg x-show="!showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Icon Eye Off (Hide) -->
                            <svg x-show="showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.059 10.059 0 013.949-5.344m4.376-2.386A10.058 10.058 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.05 10.05 0 01-1.784 3.284M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.058 10.058 0 01-3.7 5.59m-2.252-2.252a3 3 0 01-4.242-4.242" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center mb-8">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded border-gray-300 text-primaryGold focus:ring-primaryGold 
                                  dark:bg-darkBg dark:border-gray-600 cursor-pointer">
                    <label for="remember" class="ml-2 text-sm text-gray-600 dark:text-gray-300 cursor-pointer select-none font-medium">
                        Ingat Saya
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3.5 rounded-xl font-bold text-sm uppercase tracking-[0.15em] shadow-lg transform transition-all duration-300
                                           bg-gradient-to-r from-primaryGold to-[#b89548] text-[#0a0a0a]
                                           hover:shadow-[0_0_25px_rgba(212,175,55,0.5)] hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                    <span>Masuk Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
            
            <!-- Footer Form -->
            <div class="mt-8 text-center pt-6 border-t border-gray-100 dark:border-gray-700">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-primaryGold hover:text-[#eebb5d] transition-colors ml-1 underline decoration-primaryGold/30 hover:decoration-primaryGold">
                        Daftar Disini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection