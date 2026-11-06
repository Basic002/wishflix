<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{
    protected $model = Game::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $id = fake()->numberBetween(1, 100);

        return [
            'title' => fake()->unique()->words(fake()->numberBetween(1, 4), true),
            'synopsis' => fake()->paragraph(3),
            'release_year' => fake()->numberBetween(2010, 2026),
            'rating' => fake()->randomFloat(1, 3.5, 5.0),
            'playtime_hours' => fake()->numberBetween(15, 120),
            'cover_url' => "https://via.assets.so/game.png?id={$id}&q=95&w=300&h=450&fit=cover",
            'featured' => false,
            'status' => fake()->randomElement(['Disponible', 'Bientôt disponible', 'En cours']),
            'category_id' => Category::factory(),
        ];
    }

    /**
     * Indicate that the game is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }
}
