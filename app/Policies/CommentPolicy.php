<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Item;
use App\Models\User;

class CommentPolicy
{
    public function create(User $user, Item $item): bool
    {
        return $item->board->workspace->roleFor($user) !== null;
    }

    public function delete(User $user, Comment $comment): bool
    {
        $workspace = $comment->item->board->workspace;

        return $comment->user_id === $user->id || $workspace->isAdmin($user);
    }
}

