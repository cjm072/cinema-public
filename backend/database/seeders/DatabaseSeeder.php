<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\BookedSeat;
use App\Models\Payment;
use App\Models\Ticket;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $customers = User::factory(5)->create([
            'role' => 'customer',
        ]);

        $staffs = User::factory(3)->create([
            'role' => 'staff',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Cinemas
        |--------------------------------------------------------------------------
        */

        $cinemas = Cinema::factory(3)->create();


        /*
        |--------------------------------------------------------------------------
        | Halls + Seats
        |--------------------------------------------------------------------------
        */

        foreach ($cinemas as $cinema) {

            $halls = collect();

            for ($i = 1; $i <= 3; $i++) {

                $hall = Hall::factory()->create([
                    'cinema_id' => $cinema->id,
                    'name' => 'Hall ' . $i,
                ]);

                $halls->push($hall);
            }


            foreach ($halls as $hall) {

                // Create 40 seats per hall
                $rows = ['A','B','C','D','E'];

                foreach ($rows as $row) {

                    for ($i = 1; $i <= 8; $i++) {

                        Seat::create([
                            'hall_id' => $hall->id,
                            'row' => $row,
                            'seat_number' => $i,
                            'seat_type' => 'normal',
                        ]);
                    }
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Movies
        |--------------------------------------------------------------------------
        */

        $movies = Movie::factory(20)->create();


        /*
        |--------------------------------------------------------------------------
        | Showtimes
        |--------------------------------------------------------------------------
        */

        $halls = Hall::all();

        foreach ($movies as $movie) {

            Showtime::factory(3)->create([
                'movie_id' => $movie->id,
                'hall_id' => $halls->random()->id,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Bookings
        |--------------------------------------------------------------------------
        */

        $showtimes = Showtime::all();


        foreach ($customers as $customer) {

            $booking = Booking::factory()->create([
                'user_id' => $customer->id,
                'showtime_id' => $showtimes->random()->id,
                'status' => 'confirmed',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Booked Seats
            |--------------------------------------------------------------------------
            */

            $showtime = $booking->showtime;

            $availableSeats = Seat::where(
                'hall_id',
                $showtime->hall_id
            )
            ->inRandomOrder()
            ->limit(3)
            ->get();


            foreach ($availableSeats as $seat) {

                $bookedSeat = BookedSeat::create([
                    'booking_id' => $booking->id,
                    'showtime_id' => $showtime->id,
                    'seat_id' => $seat->id,
                    'status' => 'booked',
                    'locked_at' => null,
                ]);


                /*
                |--------------------------------------------------------------------------
                | Ticket
                |--------------------------------------------------------------------------
                */

                Ticket::factory()->create([
                    'booking_id' => $booking->id,
                    'booked_seat_id' => $bookedSeat->id,
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | Payment
            |--------------------------------------------------------------------------
            */

            Payment::factory()->create([
                'booking_id' => $booking->id,
                'status' => 'completed',
                'amount' => $availableSeats->count() * $showtime->price,
                'payment_time' => now(),
            ]);
        }
    }
}
