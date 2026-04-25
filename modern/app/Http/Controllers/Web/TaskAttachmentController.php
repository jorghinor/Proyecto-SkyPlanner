<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaskAttachmentController extends Controller
{
    public function store(Request $request, Task $task): RedirectResponse
    {
        $request->validate([
            'attachment' => ['required', 'file', 'max:10240'], // 10MB
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('attachment');
        $path = $file->store('task-attachments/'.$task->id, 'public');

        TaskAttachment::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'File attached to task.');
    }

    public function download(TaskAttachment $attachment): StreamedResponse
    {
        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    public function destroy(TaskAttachment $attachment): RedirectResponse
    {
        if ($attachment->user_id !== auth()->id() && !auth()->user()->is_super_admin) {
            abort(403);
        }

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Task attachment removed.');
    }
}
