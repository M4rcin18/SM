<?php

namespace App\Policies;

use App\Models\Competition;
use App\Models\User;

class CompetitionPolicy
{
    public function viewAny(User $user): bool                  { return $this->isStaff($user); }
    public function view(User $user, Competition $c): bool     { return $this->isStaff($user); }
    public function create(User $user): bool                   { return $this->isStaff($user); }
    public function update(User $user, Competition $c): bool   { return $this->isStaff($user); }
    public function delete(User $user, Competition $c): bool   { return $user->role === 'admin'; }

    private function isStaff(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }
}
