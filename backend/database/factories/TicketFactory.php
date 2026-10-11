<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement([
            'valid',
            'used',
            'expired'
        ]);

        return [
            'booking_id' => null,

            'booked_seat_id' => null,

            'qr_code_data' => (string) Str::uuid(),

            'issued_at' => fake()->dateTimeBetween('-30 days', 'now'),

            'status' => $status,

            'used_at' => $status === 'used'
                ? fake()->dateTimeBetween('-30 days', 'now')
                : null,
        ];
    }
}
