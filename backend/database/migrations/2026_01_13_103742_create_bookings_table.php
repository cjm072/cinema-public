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

            // Foreign keys
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete(); // If a user is deleted, their bookings are deleted

            $table->foreignId('showtime_id')
                  ->constrained()
                  ->cascadeOnDelete(); // If a showtime is deleted, bookings are deleted

            // Booking info
            $table->dateTime('booking_time'); // Time the booking was made
            $table->string('status');          // e.g., pending, confirmed, cancelled
            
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
