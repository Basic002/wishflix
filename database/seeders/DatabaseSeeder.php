<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Compte démo pour WishFlix
        User::firstOrCreate(
            ['email' => 'demo@wishflix.com'],
            [
                'name' => 'Utilisateur Démo',
                'password' => Hash::make('demo1234'),
            ]
        );

        $this->call([
            CategorySeeder::class,
            PlatformSeeder::class,
            GameSeeder::class,
        ]);
    }
}
