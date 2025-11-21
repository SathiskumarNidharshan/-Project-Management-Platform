<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $workspace = $this->currentWorkspace($request);

        if (!$workspace) {
            return redirect()->route('workspaces.index');
        }
        $user = $request->user();

        $recentBoards = $workspace->boards()
            ->ordered()
            ->withCount('items')
            ->limit(6)
            ->get(['id', 'name', 'slug', 'color', 'icon', 'workspace_id']);

        $myItems = Item::with(['board:id,name,slug,color'])
            ->whereHas('board', fn ($query) => $query->where('workspace_id', $workspace->id))
            ->where(function ($query) use ($user) {
                $query->where('assignee_id', $user->id)
                    ->orWhere('created_by', $user->id);
            })
            ->orderByRaw('due_date is null, due_date asc')
            ->limit(8)
            ->get(['id', 'title', 'status', 'priority', 'due_date', 'assignee_id', 'board_id']);

        $activity = Activity::with('user:id,name,avatar_path')
            ->where('workspace_id', $workspace->id)
            ->latest()
            ->limit(15)
            ->get(['id', 'workspace_id', 'board_id', 'user_id', 'action', 'subject_type', 'subject_id', 'properties', 'created_at']);

        $stats = [
            'boardCount' => $workspace->boards()->count(),
            'activeItems' => Item::whereHas('board', fn ($q) => $q->where('workspace_id', $workspace->id))
                ->whereNull('completed_at')
                ->count(),
            'completedThisWeek' => Item::whereHas('board', fn ($q) => $q->where('workspace_id', $workspace->id))
                ->whereBetween('completed_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
            'overdue' => Item::whereHas('board', fn ($q) => $q->where('workspace_id', $workspace->id))
                ->whereNull('completed_at')
                ->whereDate('due_date', '<', now()->toDateString())
                ->count(),
        ];

        return Inertia::render('Dashboard/Index', [
            'workspace' => $workspace->only(['id', 'name', 'slug', 'color']),
            'recentBoards' => $recentBoards,
            'myItems' => $myItems,
            'activity' => $activity,
            'stats' => $stats,
        ]);
    }
}

