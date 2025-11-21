<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function view(User $user, Item $item): bool
    {
        return $item->board->workspace->roleFor($user) !== null;
    }

    public function create(User $user, Item $item): bool
    {
        return in_array($item->board->workspace->roleFor($user), ['admin', 'member']);
    }

    public function update(User $user, Item $item): bool
    {
        $role = $item->board->workspace->roleFor($user);

        return in_array($role, ['admin', 'member']) || $item->created_by === $user->id;
    }

    public function delete(User $user, Item $item): bool
    {
        return $item->board->workspace->isAdmin($user) || $item->created_by === $user->id;
    }
}

