<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Nama tabel jadi 'kategori_foto'
        Schema::create('kategori_foto', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori'); // Contoh: Wedding, Pre-Wedding
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_foto');
    }
};