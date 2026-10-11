<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Showtime>
 */
class ShowtimeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-30 days', '+30 days');

        $duration = fake()->numberBetween(90, 180);

        return [
            'movie_id' => null,
            'hall_id' => null,

            'start_time' => $start,

            'end_time' => (clone $start)
                ->modify("+{$duration} minutes"),

            'price' => fake()->randomElement([
                12.00,
                15.00,
                18.00,
                20.00
            ]),
        ];
    }
}
