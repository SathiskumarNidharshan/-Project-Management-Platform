<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Comment;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function store(Request $request, Item $item): RedirectResponse
    {
        $this->authorize('update', $item);

        $data = $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $path = $data['file']->store('attachments', 'public');

        $item->attachments()->create([
            'user_id' => $request->user()->id,
            'disk' => 'public',
            'path' => $path,
            'file_name' => $data['file']->getClientOriginalName(),
            'mime_type' => $data['file']->getMimeType(),
            'size' => $data['file']->getSize(),
        ]);

        return back()->with('success', 'File uploaded.');
    }

    public function destroy(Attachment $attachment): RedirectResponse
    {
        $attachable = $attachment->attachable;

        if ($attachable instanceof Item) {
            $this->authorize('update', $attachable);
        } elseif ($attachable instanceof Comment) {
            $this->authorize('delete', $attachable);
        }

        Storage::disk($attachment->disk)->delete($attachment->path);
        $attachment->delete();

        return back()->with('success', 'Attachment removed.');
    }
}

