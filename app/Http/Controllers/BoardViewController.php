<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\BoardView;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BoardViewController extends Controller
{
    public function store(Request $request, Board $board): RedirectResponse
    {
        $this->authorize('update', $board);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:table,list,kanban,calendar,timeline,form,chart'],
            'config' => ['nullable', 'array'],
        ]);

        $position = (int) $board->views()->max('position') + 1;

        $board->views()->create([
            'name' => $data['name'],
            'type' => $data['type'],
            'config' => $data['config'] ?? [],
            'position' => $position,
        ]);

        return back()->with('success', 'View saved.');
    }

    public function update(Request $request, BoardView $boardView): RedirectResponse
    {
        $this->authorize('update', $boardView->board);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'config' => ['nullable', 'array'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        if (! empty($data['is_default'])) {
            $boardView->board->views()->update(['is_default' => false]);
        }

        $boardView->update($data);

        return back()->with('success', 'View updated.');
    }

    public function destroy(BoardView $boardView): RedirectResponse
    {
        $this->authorize('update', $boardView->board);

        $boardView->delete();

        return back()->with('success', 'View removed.');
    }
}

