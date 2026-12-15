<?php

namespace Database\Factories;

use App\Models\Music;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Music>
 */
class MusicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'artist' => fake()->name(),
            'album' => fake()->words(2, true),
            'genre' => fake()->randomElement(['Pop', 'Rock', 'Jazz', 'Hip-Hop', 'R&B', 'Indie']),
            'release_year' => fake()->numberBetween(1990, 2026),
        ];
    }
}