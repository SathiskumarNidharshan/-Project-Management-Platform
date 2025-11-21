<?php

namespace App\Policies;

use App\Models\Board;
use App\Models\User;
use App\Models\Workspace;

class BoardPolicy
{
    public function view(User $user, Board $board): bool
    {
        return $board->workspace->roleFor($user) !== null;
    }

    public function create(User $user, Workspace $workspace): bool
    {
        return in_array($workspace->roleFor($user), ['admin', 'member']);
    }

    public function update(User $user, Board $board): bool
    {
        return in_array($board->workspace->roleFor($user), ['admin', 'member']);
    }

    public function delete(User $user, Board $board): bool
    {
        return $board->workspace->isAdmin($user);
    }
}

