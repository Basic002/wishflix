<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');
        $platforms = Platform::all()->keyBy('name');

        $curatedGames = [
            [
                'title' => 'The Witcher 3',
                'synopsis' => 'Incarnez Geralt de Riv, un chasseur de monstres professionnel, dans un monde ouvert fantastique rempli de quêtes épiques et de choix moraux difficiles.',
                'release_year' => 2015,
                'rating' => 4.8,
                'playtime_hours' => 100,
                'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
                'featured' => true,
                'status' => 'Disponible',
                'category_id' => $categories['RPG']->id ?? 1,
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Elden Ring',
                'synopsis' => "Un RPG d'action en monde ouvert développé par FromSoftware et George R.R. Martin.",
                'release_year' => 2022,
                'rating' => 4.9,
                'playtime_hours' => 85,
                'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'Disponible',
                'category_id' => $categories['Action']->id ?? 2,
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Cyberpunk 2077',
                'synopsis' => 'Plongez dans Night City, une mégalopole obsédée par le pouvoir, le glamour et les modifications corporelles.',
                'release_year' => 2020,
                'rating' => 4.5,
                'playtime_hours' => 60,
                'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'Disponible',
                'category_id' => $categories['RPG']->id ?? 1,
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Red Dead Redemption 2',
                'synopsis' => "L'épopée de hors-la-loi Arthur Morgan et de la bande de Dutch van der Linde.",
                'release_year' => 2018,
                'rating' => 4.7,
                'playtime_hours' => 90,
                'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'Disponible',
                'category_id' => $categories['Aventure']->id ?? 3,
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Hollow Knight',
                'synopsis' => "Explorez un vaste royaume souterrain en ruines, combattez des créatures corrompues et dévoilez d'anciens mystères.",
                'release_year' => 2017,
                'rating' => 4.9,
                'playtime_hours' => 40,
                'cover_url' => 'https://via.assets.so/game.png?id=5&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'Disponible',
                'category_id' => $categories['Action']->id ?? 2,
                'platforms' => ['PC', 'Nintendo Switch'],
            ],
            [
                'title' => "Baldur's Gate 3",
                'synopsis' => "Rassemblez votre groupe et retournez dans les Royaumes Oubliés dans une aventure de rôle nouvelle génération acclamée par la critique.",
                'release_year' => 2023,
                'rating' => 4.9,
                'playtime_hours' => 120,
                'cover_url' => 'https://via.assets.so/game.png?id=6&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'Disponible',
                'category_id' => $categories['RPG']->id ?? 1,
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
        ];

        foreach ($curatedGames as $data) {
            $platformNames = $data['platforms'];
            unset($data['platforms']);

            $game = Game::create($data);

            $ids = [];
            foreach ($platformNames as $pName) {
                if (isset($platforms[$pName])) {
                    $ids[] = $platforms[$pName]->id;
                }
            }
            if (!empty($ids)) {
                $game->platforms()->attach($ids);
            }
        }

        // US1 : Factory pour compléter à 20 jeux variés
        $allPlatforms = Platform::all();
        $allCategories = Category::all();

        Game::factory()
            ->count(14)
            ->recycle($allCategories)
            ->create()
            ->each(function (Game $game) use ($allPlatforms) {
                $count = min(rand(1, 3), $allPlatforms->count());
                $game->platforms()->attach($allPlatforms->random($count)->pluck('id'));
            });
    }
}
