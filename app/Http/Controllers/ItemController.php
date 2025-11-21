<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Board;
use App\Models\Item;
use App\Models\ItemFieldValue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;   // ✔️ Correct import


class ItemController extends Controller
{
    public function store(Request $request, Board $board): RedirectResponse
    {
        $this->authorize('update', $board);

        $data = $this->validatePayload($request, true);

        $item = DB::transaction(function () use ($board, $request, $data) {
            $position = (int) $board->items()->max('position') + 1;

            $item = $board->items()->create([
                'folder_id' => $data['folder_id'] ?? null,
                'created_by' => $request->user()->id,
                'assignee_id' => $data['assignee_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 'todo',
                'priority' => $data['priority'] ?? 'medium',
                'start_date' => $data['start_date'] ?? null,
                'due_date' => $data['due_date'] ?? null,
                'position' => $position,
            ]);

            $this->syncFieldValues($item, $data['field_values'] ?? []);

            Activity::create([
                'workspace_id' => $board->workspace_id,
                'board_id' => $board->id,
                'user_id' => $request->user()->id,
                'action' => 'item.created',
                'subject_type' => Item::class,
                'subject_id' => $item->id,
                'properties' => ['title' => $item->title],
            ]);

            return $item;
        });

        return redirect()
            ->route('boards.show', $board)
            ->with('success', 'Item created.');
    }

    public function edit(Board $board, Item $item)
    {
        $this->authorize('view', $item);

        return Inertia::render('Items/Edit', [
            'board' => $board,
            'item' => $item->load('assignee'),
            'statuses' => $board->settings['statuses'] ?? ['Backlog', 'In Progress', 'Done'],
            'priorities' => ['low', 'medium', 'high', 'urgent'],
        ]);
    }


    public function update(Request $request, Item $item): RedirectResponse
    {
        $this->authorize('update', $item);

        $data = $this->validatePayload($request, false);

        DB::transaction(function () use ($item, $data) {
            $item->update([
                'folder_id' => $data['folder_id'] ?? $item->folder_id,
                'assignee_id' => $data['assignee_id'] ?? $item->assignee_id,
                'title' => $data['title'] ?? $item->title,
                'description' => $data['description'] ?? $item->description,
                'status' => $data['status'] ?? $item->status,
                'priority' => $data['priority'] ?? $item->priority,
                'start_date' => $data['start_date'] ?? $item->start_date,
                'due_date' => $data['due_date'] ?? $item->due_date,
            ]);

            if (!empty($data['field_values'])) {
                $this->syncFieldValues($item, $data['field_values']);
            }
        });

        return back()->with('success', 'Item updated.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $this->authorize('delete', $item);

        $board = $item->board;

        $item->delete();

        return redirect()
            ->route('boards.show', $board)
            ->with('success', 'Item deleted.');
    }

    public function bulk(Request $request, Board $board): RedirectResponse
    {
        $this->authorize('update', $board);

        $data = $request->validate([
            'item_ids' => ['required', 'array'],
            'item_ids.*' => ['string'],
            'status' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'folder_id' => ['nullable', 'string', 'exists:folders,id'],
        ]);

        Item::whereIn('id', $data['item_ids'])
            ->where('board_id', $board->id)
            ->update(array_filter([
                'status' => $data['status'] ?? null,
                'assignee_id' => $data['assignee_id'] ?? null,
                'folder_id' => $data['folder_id'] ?? null,
            ], fn($value) => $value !== null));

        return back()->with('success', 'Items updated.');
    }

    private function validatePayload(Request $request, bool $requireTitle): array
    {
        return $request->validate([
            'folder_id' => ['nullable', 'string', 'exists:folders,id'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'title' => [$requireTitle ? 'required' : 'sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'priority' => ['nullable', 'in:low,medium,high,urgent'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'field_values' => ['nullable', 'array'],
        ]);
    }

    private function syncFieldValues(Item $item, array $values): void
    {
        if (empty($values)) {
            return;
        }

        $payload = [];

        foreach ($values as $fieldId => $value) {
            $payload[] = [
                'item_id' => $item->id,
                'field_id' => $fieldId,
                'value_text' => is_string($value) ? $value : null,
                'value_number' => is_numeric($value) ? $value : null,
                'value_date' => $value['date'] ?? null,
                'value_json' => is_array($value) ? $value : null,
            ];
        }

        ItemFieldValue::upsert(
            $payload,
            ['item_id', 'field_id'],
            ['value_text', 'value_number', 'value_date', 'value_json']
        );
    }
}
