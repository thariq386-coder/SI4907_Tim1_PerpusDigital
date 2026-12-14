<?php

namespace App\Policies;

use App\Models\User;
use App\Models\FasilitasArea;

class FasilitasAreaPolicy
{
    public function update(User $user, FasilitasArea $fasilitasArea): bool
    {
        return in_array($user->role, ['admin', 'member'], true);
    }

    public function delete(User $user, FasilitasArea $fasilitasArea): bool
    {
        return $user->role === 'admin';
    }
}