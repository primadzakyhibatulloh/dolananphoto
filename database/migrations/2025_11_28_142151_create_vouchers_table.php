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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Contoh: PHOTOSOED50
            $table->enum('type', ['fixed', 'percent']); // Tipe diskon: jumlah tetap atau persentase
            $table->decimal('value', 10, 2); // Nilai diskon (misalnya 50000 atau 10.00)
            $table->integer('max_uses')->default(1); // Batas maksimum penggunaan
            $table->integer('used_count')->default(0); // Jumlah yang sudah digunakan
            $table->decimal('min_purchase', 10, 2)->default(0); // Pembelian minimal untuk berlaku
            $table->dateTime('expiry_date')->nullable(); // Masa berlaku voucher
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};