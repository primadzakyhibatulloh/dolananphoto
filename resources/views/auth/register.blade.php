@extends('layouts.guest_app')

@section('title', 'Daftar PhotoSoed')

@section('content')
    <!-- Container Utama dengan Background Image -->
    <div class="min-h-screen flex items-center justify-center p-6 bg-cover bg-center bg-fixed relative" 
         style="background-image: url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1600&q=80');">
        
        <!-- Overlay -->
        <div class="absolute inset-0 transition-colors duration-500 backdrop-blur-[3px]
                    bg-white/30 dark:bg-black/70"></div>

        <!-- KARTU REGISTER -->
        <div class="relative z-10 w-full max-w-lg p-8 sm:p-10 rounded-2xl shadow-2xl transform transition-all duration-300
                    bg-white border border-gray-200
                    dark:bg-[#1a1a1a] dark:border-primaryGold/30 dark:shadow-[0_0_40px_rgba(212,175,55,0.15)]" 
             data-aos="zoom-in">
            
            <!-- Header Kartu -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-heading font-bold mb-2 tracking-tight transition-colors
                           text-gray-900 dark:text-primaryGold">
                    Buat Akun Baru
                </h2>
                <p class="text-sm font-body text-gray-500 dark:text-gray-400">
                    Mulai perjalanan visual Anda bersama kami
                </p>
                <div class="w-12 h-1 bg-primaryGold mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Form Register -->
            <form method="POST" action="{{ route('register') }}" x-data="{ showPassword: false }">
                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-5 relative">
                    <label for="name" class="block text-xs font-bold mb-2 uppercase tracking-widest transition-colors
                                             text-gray-500 dark:text-gray-300">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <!-- Icon User -->
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                            class="w-full pl-10 pr-4 py-3 rounded-lg border-2 transition-all duration-300 outline-none
                                   bg-gray-50 border-gray-200 text-gray-900 focus:border-primaryGold focus:bg-white
                                   dark:bg-[#0a0a0a] dark:border-gray-700 dark:text-white dark:focus:border-primaryGold dark:focus:shadow-[0_0_10px_rgba(212,175,55,0.2)] dark:focus:bg-[#0a0a0a]" 
                            placeholder="Nama Anda">
                    </div>
                    @error('name')
                        <span class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-5 relative">
                    <label for="email" class="block text-xs font-bold mb-2 uppercase tracking-widest transition-colors
                                              text-gray-500 dark:text-gray-300">
                        Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <!-- Icon Email -->
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                            class="w-full pl-10 pr-4 py-3 rounded-lg border-2 transition-all duration-300 outline-none
                                   bg-gray-50 border-gray-200 text-gray-900 focus:border-primaryGold focus:bg-white
                                   dark:bg-[#0a0a0a] dark:border-gray-700 dark:text-white dark:focus:border-primaryGold dark:focus:shadow-[0_0_10px_rgba(212,175,55,0.2)] dark:focus:bg-[#0a0a0a]" 
                            placeholder="nama@email.com">
                    </div>
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-5 relative">
                    <label for="password" class="block text-xs font-bold mb-2 uppercase tracking-widest transition-colors
                                                 text-gray-500 dark:text-gray-300">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <!-- Icon Key -->
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required 
                            class="w-full pl-10 pr-10 py-3 rounded-lg border-2 transition-all duration-300 outline-none
                                   bg-gray-50 border-gray-200 text-gray-900 focus:border-primaryGold focus:bg-white
                                   dark:bg-[#0a0a0a] dark:border-gray-700 dark:text-white dark:focus:border-primaryGold dark:focus:shadow-[0_0_10px_rgba(212,175,55,0.2)] dark:focus:bg-[#0a0a0a]" 
                            placeholder="Minimal 8 karakter">
                        
                        <!-- Show/Hide Toggle -->
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-primaryGold focus:outline-none transition-colors">
                            <svg x-show="!showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg x-show="showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.059 10.059 0 013.949-5.344m4.376-2.386A10.058 10.058 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.05 10.05 0 01-1.784 3.284M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.058 10.058 0 01-3.7 5.59m-2.252-2.252a3 3 0 01-4.242-4.242" /></svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-8 relative">
                    <label for="password_confirmation" class="block text-xs font-bold mb-2 uppercase tracking-widest transition-colors
                                                              text-gray-500 dark:text-gray-300">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <!-- Icon Key -->
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" required 
                            class="w-full pl-10 pr-4 py-3 rounded-lg border-2 transition-all duration-300 outline-none
                                   bg-gray-50 border-gray-200 text-gray-900 focus:border-primaryGold focus:bg-white
                                   dark:bg-[#0a0a0a] dark:border-gray-700 dark:text-white dark:focus:border-primaryGold dark:focus:shadow-[0_0_10px_rgba(212,175,55,0.2)] dark:focus:bg-[#0a0a0a]" 
                            placeholder="Ulangi Password">
                    </div>
                </div>

                <!-- Tombol Register -->
                <button type="submit" class="w-full py-3.5 rounded-xl font-bold text-sm uppercase tracking-[0.15em] shadow-lg transform transition-all duration-300
                                           bg-gradient-to-r from-primaryGold to-[#b89548] text-[#0a0a0a]
                                           hover:shadow-[0_0_25px_rgba(212,175,55,0.5)] hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                    <span>Buat Akun</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
            
            <!-- Footer Form -->
            <div class="mt-8 text-center pt-6 border-t border-gray-100 dark:border-gray-700">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold text-primaryGold hover:text-[#eebb5d] transition-colors ml-1 underline decoration-primaryGold/30 hover:decoration-primaryGold">
                        Login Disini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection