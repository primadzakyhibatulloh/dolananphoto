@extends('layouts.app')

@section('title', 'Menunggu Verifikasi')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-6 text-center">
        <div class="bg-neutralDark p-10 rounded-xl max-w-lg shadow-goldGlow border border-primaryGold/50" data-aos="zoom-in">
            <svg class="w-20 h-20 text-accentKhaki mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.3 16c-.77 1.333.192 3 1.732 3z"></path></svg>

            <h1 class="text-4xl font-heading font-bold text-primaryGold mb-4">
                Pendaftaran Terkirim!
            </h1>
            <p class="text-lg text-gray-300 font-body mb-6">
                Kami telah menerima formulir pendaftaran Pekerja Anda. Akun Anda saat ini **menunggu verifikasi** dari tim Admin.
            </p>
            <p class="text-sm text-gray-500 mb-8">
                Anda akan menerima notifikasi email setelah akun Anda diaktifkan dan dapat mengakses Dashboard Pekerja.
            </p>
            <a href="{{ route('landing') }}" class="inline-block px-8 py-3 bg-primaryGold text-darkBg rounded-full font-semibold hover:bg-accentKhaki transition duration-300">
                Kembali ke Beranda
            </a>
        </div>
    </div>
@endsection