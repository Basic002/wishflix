<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

/**
 * Bonus 3 : droits sur les jeux du catalogue. Seul un administrateur
 * peut créer, modifier ou supprimer un jeu (les invités sont refusés
 * d'office : les méthodes reçoivent toujours un User).
 */
class GamePolicy
{
    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Game $game): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Game $game): bool
    {
        return $user->is_admin;
    }
}
