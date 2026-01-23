<?php

namespace App\Policies;

use App\Models\User;

class AdminPolicy
{
    public function delete(User $user)
    {
        return strtolower($user->email) === 'admin@email.com';
    }
}
