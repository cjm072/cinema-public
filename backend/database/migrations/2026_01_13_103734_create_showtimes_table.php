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
        Schema::create('showtimes', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('movie_id')
                  ->constrained()
                  ->cascadeOnDelete(); // If a movie is deleted, its showtimes are deleted

            $table->foreignId('hall_id')
                  ->constrained()
                  ->cascadeOnDelete(); // If a hall is deleted, its showtimes are deleted

            // Schedule and price
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->decimal('price', 8, 2); // e.g., 15.50
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};
