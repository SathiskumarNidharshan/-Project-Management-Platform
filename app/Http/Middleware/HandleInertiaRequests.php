<?php

namespace App\Http\Middleware;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $currentWorkspace = null;
        $workspaceOptions = [];

        if ($user) {
            $workspaceId = $request->session()->get('current_workspace_id');
            if (!$workspaceId) {
                $workspaceId = optional($user->workspaces()->first())->id ?? optional($user->ownedWorkspaces()->first())->id;
                if ($workspaceId) {
                    $request->session()->put('current_workspace_id', $workspaceId);
                }
            }

            if ($workspaceId) {
                $currentWorkspace = Workspace::with('boards:id,workspace_id,name,slug,color,icon')
                    ->select('id', 'name', 'slug', 'color')
                    ->find($workspaceId);
            }

            $workspaceOptions = $user->workspaces()
                ->select('workspaces.id', 'workspaces.name', 'workspaces.slug', 'workspaces.color')
                ->orderBy('workspaces.name')
                ->get();
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? $user->only(['id', 'name', 'username', 'email', 'avatar_path', 'role', 'timezone']) : null,
            ],
            'currentWorkspace' => $currentWorkspace,
            'workspaceOptions' => $workspaceOptions,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
