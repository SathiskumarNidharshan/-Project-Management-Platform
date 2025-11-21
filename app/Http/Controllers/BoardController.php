<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BoardController extends Controller
{
    public function store(Request $request, Workspace $workspace): RedirectResponse
    {
        $this->authorize('create', [Board::class, $workspace]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:16'],
            'icon' => ['nullable', 'string', 'max:32'],
            'default_view_type' => ['required', 'in:table,list,kanban,calendar,timeline,form,chart'],
        ]);

        $position = (int) $workspace->boards()->max('position') + 1;

        $board = $workspace->boards()->create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(5)),
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? null,
            'icon' => $data['icon'] ?? null,
            'default_view_type' => $data['default_view_type'],
            'position' => $position,
            'settings' => [
                'statuses' => ['Backlog', 'In Progress', 'Review', 'Done'],
            ],
        ]);

        $board->views()->createMany([
            ['name' => 'Table', 'type' => 'table', 'config' => [], 'is_default' => true, 'position' => 1],
            ['name' => 'Kanban', 'type' => 'kanban', 'config' => [], 'position' => 2],
        ]);

        return redirect()
            ->route('boards.show', $board)
            ->with('success', 'Board created.');
    }

    public function show(Request $request, Board $board): Response
    {
        $this->authorize('view', $board);

        $board->load([
            'workspace:id,name,slug,color',
            'views:id,board_id,name,type,config,is_default,position',
            'fields' => fn($query) => $query->with('options')->orderBy('position'),
            'folders' => fn($query) => $query->orderBy('position'),
            'items' => function ($query) use ($request) {
                $query->with([
                    'assignee:id,name,avatar_path',
                    'creator:id,name',
                    'folder:id,name',
                ])
                    ->orderBy('position')
                    ->limit(200);

                if ($request->filled('status')) {
                    $query->where('status', $request->string('status'));
                }
            },
        ]);

        return Inertia::render('Boards/Show', [
            'board' => $board,
            'views' => $board->views,
            'fields' => $board->fields,
            'folders' => $board->folders,
            'items' => $board->items,
            'filters' => [
                'status' => $request->filled('status') ? $request->string('status')->toString() : null,
            ],
        ]);
    }

    public function update(Request $request, Board $board): RedirectResponse
    {
        $this->authorize('update', $board);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:16'],
            'icon' => ['nullable', 'string', 'max:32'],
            'default_view_type' => ['required', 'in:table,list,kanban,calendar,timeline,form,chart'],
            'settings' => ['nullable', 'array'],
        ]);

        $board->update($data);

        return back()->with('success', 'Board updated.');
    }

    public function destroy(Board $board): RedirectResponse
    {
        $this->authorize('delete', $board);

        $board->delete();

        return redirect()
            ->route('workspaces.show', $board->workspace)
            ->with('success', 'Board archived.');
    }
}
