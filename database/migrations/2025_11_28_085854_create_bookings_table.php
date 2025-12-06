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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            // Foreign keys ke tabel yang sudah dibuat:
            $table->foreignId('layanan_id')->constrained('layanan')->onDelete('cascade'); 
            $table->foreignId('fotografer_id')->nullable()->constrained('pekerja')->onDelete('set null');
            $table->foreignId('mua_id')->nullable()->constrained('pekerja')->onDelete('set null'); 

            $table->dateTime('tanggal_waktu_mulai');
            $table->dateTime('tanggal_waktu_akhir'); 
            $table->text('catatan')->nullable();
            
            $table->enum('status', ['pending', 'confirmed', 'paid', 'completed', 'cancelled'])->default('pending');
            $table->decimal('total_harga', 12, 2); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};