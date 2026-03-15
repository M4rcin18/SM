<?php

namespace App\Policies;

use App\Models\Season;
use App\Models\User;

class SeasonPolicy
{
    public function viewAny(User $user): bool           { return $this->isStaff($user); }
    public function view(User $user, Season $s): bool   { return $this->isStaff($user); }
    public function create(User $user): bool            { return $this->isStaff($user); }
    public function update(User $user, Season $s): bool { return $this->isStaff($user); }
    public function delete(User $user, Season $s): bool { return $user->role === 'admin'; }

    private function isStaff(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }
}
