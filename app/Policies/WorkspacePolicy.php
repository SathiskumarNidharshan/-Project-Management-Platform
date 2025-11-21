<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Workspace;

class WorkspacePolicy
{
    public function viewAny(User $user): bool
    {
        return $user !== null;
    }

    public function view(User $user, Workspace $workspace): bool
    {
        return $workspace->roleFor($user) !== null;
    }

    public function create(User $user): bool
    {
        return $user !== null;
    }

    public function update(User $user, Workspace $workspace): bool
    {
        return $workspace->isAdmin($user);
    }

    public function delete(User $user, Workspace $workspace): bool
    {
        return $workspace->isAdmin($user);
    }

    public function invite(User $user, Workspace $workspace): bool
    {
        return $workspace->roleFor($user) === 'admin';
    }
}

