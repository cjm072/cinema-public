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

            // Foreign key to booking
            $table->foreignId('booking_id')
                  ->constrained()
                  ->cascadeOnDelete(); // If booking is deleted, payment is deleted

            $table->decimal('amount', 10, 2); // e.g., 45.50
            $table->string('method');         // e.g., 'credit_card', 'paypal'
            $table->enum('status', ['pending', 'completed', 'failed']); // Payment status
            $table->dateTime('payment_time')->nullable(); // Time payment was made
            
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
