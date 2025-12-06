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
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            $table->foreignId('pekerja_id')->constrained('pekerja')->onDelete('cascade'); 
            
            $table->unsignedTinyInteger('rating')->comment('Nilai 1 sampai 5');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['booking_id', 'pekerja_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};