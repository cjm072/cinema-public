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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Foreign key to booked_seat
            $table->foreignId('booked_seat_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('qr_code_data')->unique(); // QR code string
            $table->dateTime('issued_at');            // Time ticket is issued
            $table->enum('status', ['valid', 'used', 'expired'])->default('valid');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
