@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-6">

    <header class="text-center mb-10" data-aos="fade-down">
        <h1 class="text-6xl font-heading font-bold text-red-600 leading-tight tracking-wider">
            Selamat Datang di PhotoSoed
        </h1>
        <p class="text-2xl text-gray-400 font-body mt-2">
            Ini adalah penerapan styling mewah menggunakan tema kustom Anda.
        </p>
    </header>

    <div class="w-full max-w-lg p-8 rounded-xl bg-neutralDark border border-primaryGold/30 shadow-goldGlow"
         data-aos="fade-up" data-aos-delay="300">

        <button
            class="w-full mb-6 bg-accentKhaki hover:bg-primaryGold text-darkBg font-bold py-3 px-4 rounded-lg transition duration-300 transform hover:scale-[1.02]">
            Lihat Portofolio Emas
        </button>

        <form>
            <div class="mb-4">
                <label for="email"
                       class="block text-sm font-medium text-gray-400 text-left mb-1">Email Anda</label>
                <input type="email" id="email"
                       class="form-input w-full rounded-lg border-gray-600 bg-darkBg text-white
                       focus:border-primaryGold focus:ring-primaryGold"
                       placeholder="Masukkan email...">
            </div>
        </form>

    </div>
</div>
@endsection
