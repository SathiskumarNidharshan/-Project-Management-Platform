<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Comment;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Item $item): RedirectResponse
    {
        $this->authorize('create', [Comment::class, $item]);

        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = $item->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        Activity::create([
            'workspace_id' => $item->board->workspace_id,
            'board_id' => $item->board_id,
            'user_id' => $request->user()->id,
            'action' => 'comment.created',
            'subject_type' => Comment::class,
            'subject_id' => $comment->id,
            'properties' => ['item_id' => $item->id],
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comment removed.');
    }
}

