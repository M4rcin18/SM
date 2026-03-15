<?php

namespace App\Policies;

use App\Models\FootballMatch;
use App\Models\User;

class FootballMatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, FootballMatch $match): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function update(User $user, FootballMatch $match): bool
    {
        return $this->isStaff($user);
    }

    public function delete(User $user, FootballMatch $match): bool
    {
        return $user->role === 'admin';
    }

    public function manageEvents(User $user, FootballMatch $match): bool
    {
        return $this->isStaff($user);
    }

    public function manageLineup(User $user, FootballMatch $match): bool
    {
        return $this->isStaff($user);
    }

    private function isStaff(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }
}
