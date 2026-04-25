<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\UserStory;
use App\Models\UserStoryAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Contracts\View\View;

class UserStoryAttachmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $attachments = UserStoryAttachment::query()
            ->with(['userStory.project', 'user'])
            ->when($search, function ($query) use ($search) {
                $query->where('original_name', 'ilike', "%{$search}%")
                      ->orWhere('comment', 'ilike', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->paginate(24)
            ->withQueryString();

        return view('user-story-attachments.index', [
            'attachments' => $attachments,
            'search' => $search
        ]);
    }

    public function store(Request $request, UserStory $userStory): RedirectResponse
    {
        $request->validate([
            'attachment' => ['required', 'file', 'max:10240'], // 10MB max
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('attachment');
        $path = $file->store('attachments/'.$userStory->id, 'public');

        UserStoryAttachment::create([
            'user_story_id' => $userStory->id,
            'user_id' => auth()->id(),
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'File attached successfully.');
    }

    public function download(UserStoryAttachment $attachment): StreamedResponse
    {
        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    public function destroy(UserStoryAttachment $attachment): RedirectResponse
    {
        if ($attachment->user_id !== auth()->id() && !auth()->user()->is_super_admin) {
            abort(403);
        }

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Attachment removed.');
    }
}
