<?php

namespace App\Http\Controllers;

use App\Models\WorkspaceInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InvitationController extends Controller
{
    public function show(string $token): Response
    {
        $invitation = WorkspaceInvitation::with('workspace')
            ->where('token', $token)
            ->where('status', 'pending')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->firstOrFail();

        return Inertia::render('Auth/AcceptInvitation', [
            'invitation' => [
                'email' => $invitation->email,
                'workspace' => $invitation->workspace->only(['id', 'name', 'slug']),
                'token' => $invitation->token,
            ],
        ]);
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
        ]);

        $invitation = WorkspaceInvitation::with('workspace')
            ->where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        $user = $request->user();

        abort_unless($user && $user->email === $invitation->email, 403);

        $invitation->workspace->members()->syncWithoutDetaching([
            $user->id => ['role' => $invitation->role],
        ]);

        $invitation->update([
            'status' => 'accepted',
        ]);

        $request->session()->put('current_workspace_id', $invitation->workspace->id);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Invitation accepted. Welcome aboard!');
    }
}

