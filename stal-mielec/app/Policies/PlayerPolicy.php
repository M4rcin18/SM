<?php

namespace App\Policies;

use App\Models\Player;
use App\Models\User;

class PlayerPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }

    public function view(User $user, Player $player): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }

    public function update(User $user, Player $player): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }

    public function delete(User $user, Player $player): bool
    {
        return $user->role === 'admin';
    }

    public function manageTransfers(User $user, Player $player): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }
}
