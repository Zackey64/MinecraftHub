<?php

namespace App\Policies;

use App\Models\User;
use App\Models\World;

class WorldPolicy
{
    public function view(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, World $model): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, World $model): bool
    {
        return $user->is_admin;
    }
}
