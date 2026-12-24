<?php

namespace App\Policies;

use App\Models\ReligiousEvent;
use App\Models\User;

class ReligiousEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, ReligiousEvent $event): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, ReligiousEvent $event): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, ReligiousEvent $event): bool
    {
        return $this->viewAny($user);
    }
}
