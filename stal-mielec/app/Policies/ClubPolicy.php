<?php

namespace App\Policies;

use App\Models\Club;
use App\Models\User;

class ClubPolicy
{
    public function viewAny(User $user): bool         { return $this->isStaff($user); }
    public function view(User $user, Club $c): bool   { return $this->isStaff($user); }
    public function create(User $user): bool          { return $this->isStaff($user); }
    public function update(User $user, Club $c): bool { return $this->isStaff($user); }
    public function delete(User $user, Club $c): bool { return $user->role === 'admin'; }

    private function isStaff(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }
}
