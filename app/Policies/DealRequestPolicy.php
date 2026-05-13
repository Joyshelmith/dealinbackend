<?php

namespace App\Policies;

use App\Models\DealRequest;
use App\Models\User;

class DealRequestPolicy
{
    public function update(User $user, DealRequest $dealRequest): bool
    {
        return $user->id === $dealRequest->user_id || $user->isAdmin();
    }

    public function delete(User $user, DealRequest $dealRequest): bool
    {
        return $user->id === $dealRequest->user_id || $user->isAdmin();
    }
}
