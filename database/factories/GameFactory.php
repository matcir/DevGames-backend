<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{

    protected $model = \App\Models\Game::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'release_year' => $this->faker->numberBetween(1990, 2025),
            'developer' => $this->faker->company(),
            'cover_image' => $this->faker->imageUrl(300, 400, 'games'),
        ];
    }
}
