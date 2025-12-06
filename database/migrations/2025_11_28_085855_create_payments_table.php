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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            
            $table->string('midtrans_transaction_id')->unique();
            $table->string('order_id')->unique();
            $table->decimal('amount', 12, 2);
            $table->enum('method', ['gopay', 'bank_transfer', 'credit_card', 'other'])->nullable();
            $table->enum('status', ['pending', 'success', 'expire', 'failure'])->default('pending');
            
            $table->json('raw_response')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};