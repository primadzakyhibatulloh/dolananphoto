<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan'); // Nama kolom diubah menjadi nama_layanan agar lebih jelas
            $table->text('deskripsi');
            $table->bigInteger('harga_dasar'); 
            $table->string('ikon_fontawesome')->nullable(); // ✅ PERUBAHAN: Dari thumbnail_path
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};