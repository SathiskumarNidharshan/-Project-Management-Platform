<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class WorkspaceController extends Controller
{
    public function index(Request $request): Response
    {
        $workspaces = $request->user()
            ->workspaces()
            ->withCount('boards')
            ->get(['workspaces.id', 'workspaces.name', 'workspaces.slug', 'workspaces.color', 'workspaces.description']);

        return Inertia::render('Workspaces/Index', [
            'workspaces' => $workspaces,
        ]);
    }

    public function show(Request $request, Workspace $workspace): Response
    {
        $this->authorize('view', $workspace);

        $workspace->load([
            'boards' => fn ($query) => $query->withCount('items')->ordered(),
            'members' => fn ($query) => $query->select('users.id', 'users.name', 'users.email', 'users.avatar_path'),
        ]);

        return Inertia::render('Workspaces/Show', [
            'workspace' => $workspace,
            'boards' => $workspace->boards,
            'members' => $workspace->members->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_path,
                    'role' => $user->pivot?->role ?? 'member',
                ];
            }),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Workspace::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'max:16'],
            'timezone' => ['required', 'string', 'max:60'],
        ]);

        $workspace = Workspace::create([
            'owner_id' => $request->user()->id,
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#2563eb',
            'timezone' => $data['timezone'],
        ]);

        $workspace->members()->attach($request->user()->id, [
            'role' => 'admin',
        ]);

        $request->session()->put('current_workspace_id', $workspace->id);

        return redirect()
            ->route('workspaces.show', $workspace)
            ->with('success', 'Workspace created successfully.');
    }

    public function update(Request $request, Workspace $workspace): RedirectResponse
    {
        $this->authorize('update', $workspace);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'max:16'],
            'timezone' => ['required', 'string', 'max:60'],
            'settings' => ['nullable', 'array'],
        ]);

        $workspace->update($data);

        return back()->with('success', 'Workspace updated.');
    }

    public function destroy(Request $request, Workspace $workspace): RedirectResponse
    {
        $this->authorize('delete', $workspace);

        $workspace->delete();

        if ($request->session()->get('current_workspace_id') === $workspace->id) {
            $request->session()->forget('current_workspace_id');
        }

        return redirect()->route('workspaces.index')->with('success', 'Workspace archived.');
    }
}

