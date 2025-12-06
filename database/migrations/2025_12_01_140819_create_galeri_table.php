<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Pekerja (Pemilik Foto)
            $table->foreignId('pekerja_id')->constrained('pekerja')->onDelete('cascade');
            
            // ✅ RELASI BARU: Menghubungkan ke tabel 'kategori_foto'
            // Nama kolom jadi 'kategori_foto_id'
            $table->foreignId('kategori_foto_id')
                  ->nullable()
                  ->constrained('kategori_foto')
                  ->onDelete('set null');
            
            $table->string('judul')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto_path'); // Path file di storage
            $table->string('lokasi')->nullable(); // Lokasi pemotretan
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};