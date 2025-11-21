<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class WorkspaceMemberController extends Controller
{
    public function index(Request $request, Workspace $workspace): Response
    {
        $this->authorize('view', $workspace);

        $workspace->load('members');

        return Inertia::render('Workspaces/Members', [
            'workspace' => $workspace,
            'members' => $workspace->members->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_path,
                    'role' => $user->pivot->role,
                    'lastSeenAt' => $user->pivot->last_seen_at,
                ];
            }),
            'invitations' => $workspace->invitations()
                ->latest()
                ->get(['id', 'email', 'role', 'status', 'created_at', 'expires_at']),
        ]);
    }

    public function store(Request $request, Workspace $workspace): RedirectResponse
    {
        $this->authorize('invite', $workspace);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:admin,member,viewer'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user) {
            $workspace->members()->syncWithoutDetaching([
                $user->id => ['role' => $data['role']],
            ]);

            return back()->with('success', 'Member added to workspace.');
        }

        $invitation = WorkspaceInvitation::create([
            'workspace_id' => $workspace->id,
            'invited_by' => $request->user()->id,
            'email' => $data['email'],
            'role' => $data['role'],
            'token' => Str::uuid(),
            'expires_at' => Carbon::now()->addDays(7),
        ]);

        $invitation->load('workspace');

        Notification::route('mail', $invitation->email)
            ->notify(new \App\Notifications\WorkspaceInvitationNotification($invitation));

        return back()->with('success', 'Invitation sent.');
    }

    public function update(Request $request, Workspace $workspace, User $user): RedirectResponse
    {
        $this->authorize('invite', $workspace);

        $data = $request->validate([
            'role' => ['required', 'in:admin,member,viewer'],
        ]);

        $workspace->members()->updateExistingPivot($user->id, [
            'role' => $data['role'],
        ]);

        return back()->with('success', 'Member role updated.');
    }

    public function destroy(Request $request, Workspace $workspace, User $user): RedirectResponse
    {
        $this->authorize('invite', $workspace);

        $workspace->members()->detach($user->id);

        return back()->with('success', 'Member removed.');
    }
}

