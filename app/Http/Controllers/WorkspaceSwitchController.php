<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorkspaceSwitchController extends Controller
{
    public function __invoke(Request $request, Workspace $workspace): RedirectResponse
    {
        $this->authorize('view', $workspace);

        $request->session()->put('current_workspace_id', $workspace->id);

        return redirect()->route('dashboard')->with('success', "Switched to {$workspace->name}.");
    }
}

