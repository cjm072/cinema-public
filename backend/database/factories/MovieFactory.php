<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(2),
            'director' => fake()->name(),
            'cast' => [
                fake()->name(),
                fake()->name(),
                fake()->name()
            ],
            'description' => fake()->paragraph(),
            'duration' => fake()->numberBetween(90,180),
            'genre' => fake()->randomElement([
                'Action',
                'Comedy',
                'Drama'
            ]),
            'language' => 'English',
            'subtitles' => [
                'English'
            ],
            'poster' => 'posters/1.png',
            'banner' => 'banners/1.png',
        ];
    }
}
