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
        Schema::create('pekerja', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            // Data Pekerja
            $table->enum('spesialisasi', ['fotografer', 'makeup artist']);
            $table->text('bio')->nullable(); // Untuk menyimpan pengalaman/deskripsi diri
            $table->string('portofolio_link')->nullable();
            
            // ✅ Kolom Foto Profil (Baru)
            $table->string('foto_profil')->nullable(); 
            
            // Status Verifikasi Admin
            $table->boolean('is_verified')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pekerja');
    }
};