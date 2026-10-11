<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement([
            'pending',
            'completed',
            'failed'
        ]);

        return [
            'booking_id' => null,

            'amount' => fake()->randomFloat(2, 10, 80),

            'method' => fake()->randomElement([
                'credit_card',
                'debit_card',
                'ewallet',
                'online_banking'
            ]),

            'status' => $status,

            'payment_time' => $status === 'completed'
                ? fake()->dateTimeBetween('-30 days', 'now')
                : null,
        ];
    }
}
