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
        Schema::table('bookings', function (Blueprint $table) {
            // create normal indexes first
            $table->index('user_id');
            $table->index('showtime_id');

            // then drop unique
            $table->dropUnique('bookings_user_id_showtime_id_status_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unique(['user_id', 'showtime_id', 'status']);
        });
    }
};
