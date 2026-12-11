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
    }
}
