<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BookedSeat;

class ReleaseExpiredSeats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seats:release-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Release expired held seats';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $released = BookedSeat::where('status', 'held')
            ->where('locked_at', '<', now()->subMinutes(10))
            ->delete();

        $this->info("Released {$released} expired seats.");
    }
}
