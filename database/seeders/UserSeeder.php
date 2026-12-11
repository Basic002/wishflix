<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Compte démo annoncé par la maquette login.html
        User::factory()->create([
            'name' => 'Joueur démo',
            'email' => 'demo@wishflix.com',
            'password' => 'demo1234',
        ]);

        // Compte administrateur : is_admin n'est pas dans $fillable,
        // mais une factory peut le fixer (pas d'assignation de masse depuis une requête)
        User::factory()->create([
            'name' => 'Admin WishFlix',
            'email' => 'admin@wishflix.com',
            'password' => 'admin1234',
            'is_admin' => true,
        ]);
    }
}
