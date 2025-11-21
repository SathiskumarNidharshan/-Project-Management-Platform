<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use ValidatesRequests;

    protected function currentWorkspace(Request $request): ?Workspace
    {
        $workspaceId = $request->session()->get('current_workspace_id');

        if (!$workspaceId) {
            return null;
        }

        return Workspace::with('boards:id,workspace_id,name,slug,color,icon')->find($workspaceId);
    }

    protected function ensureWorkspace(Request $request): Workspace
    {
        $workspace = $this->currentWorkspace($request);

        abort_if(!$workspace, 404, 'Workspace not selected');

        return $workspace;
    }
}
