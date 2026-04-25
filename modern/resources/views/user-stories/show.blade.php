@extends('layouts.app')

@section('title', 'Story: ' . $userStory->title)

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex-1">
            <div class="flex items-center gap-3">
                <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-black uppercase text-sky-600 border border-sky-200 tracking-widest">{{ $userStory->scope }}</span>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $userStory->title }}</h1>
            </div>
            <p class="mt-2 text-sm text-slate-500 font-medium">
                Project: <span class="text-slate-900 font-bold underline decoration-sky-500/30">{{ $userStory->project?->name }}</span>
                <span class="mx-3 text-slate-300">|</span>
                Priority: <span class="text-slate-700 font-bold uppercase tracking-widest text-[10px]">{{ $userStory->priority ?? 'N/A' }}</span>
                <span class="mx-3 text-slate-300">|</span>
                Owner: <span class="text-slate-700 font-bold">{{ $userStory->owner?->first_name ?? 'Unassigned' }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('user-stories.edit', $userStory) }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 active:scale-95">Edit Story</a>
            <a href="{{ route('backlog.index') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">Back</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-4">Description</h2>
                <div class="text-slate-700 leading-relaxed bg-slate-50/50 p-6 rounded-xl border border-slate-100">
                    {{ $userStory->description ?: 'No description provided.' }}
                </div>

                <div class="mt-8 border-t border-slate-100 pt-6">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-4">Acceptance Criteria</h2>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-inner italic text-slate-600 whitespace-pre-line leading-relaxed">
                        {{ $userStory->acceptance_criteria ?: 'No criteria defined.' }}
                    </div>
                </div>
            </section>

            <!-- Attachments List -->
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-6">Attachments ({{ $userStory->attachments->count() }})</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @forelse($userStory->attachments as $file)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between group hover:border-sky-300 transition">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <div class="bg-sky-100 h-10 w-10 rounded-full flex items-center justify-center text-sky-600 shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                </div>
                                <div class="truncate">
                                    <p class="text-xs font-bold text-slate-800 truncate" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                                    <p class="text-[10px] text-slate-400 uppercase font-black">{{ number_format($file->size / 1024, 1) }} KB</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('attachments.download', $file) }}" class="text-sky-600 hover:text-sky-800 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                </a>
                                @if($file->user_id === auth()->id() || auth()->user()->is_super_admin)
                                    <form action="{{ route('attachments.destroy', $file) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 p-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-6 text-center text-xs text-slate-400 italic">No files attached to this story.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- Sidebar -->
        <aside class="space-y-6">
            <!-- Upload Panel -->
            <div class="glass-panel p-6 bg-slate-900 text-white shadow-xl">
                <h3 class="text-sm font-black uppercase tracking-widest text-sky-400 mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0l-4 4m4-4v12" /></svg>
                    Attach File
                </h3>
                <form action="{{ route('attachments.store', $userStory) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Select File</label>
                        <input type="file" name="attachment" required
                               class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-sky-600 file:text-white hover:file:bg-sky-500 cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Comment</label>
                        <textarea name="comment" rows="2" placeholder="e.g. Prototype screenshot"
                                  class="w-full rounded-xl bg-white/10 border border-white/20 px-4 py-3 text-white focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 transition text-xs"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-sky-600 py-4 font-black uppercase tracking-widest text-xs transition hover:bg-sky-500 shadow-lg shadow-sky-900/50 active:scale-[0.98]">
                        Upload Attachment
                    </button>
                </form>
            </div>

            <!-- Stats -->
            <div class="glass-panel p-6 bg-white shadow-sm border border-slate-100">
                <h3 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-4">Story Progress</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Estimated:</span>
                        <span class="font-bold text-slate-900">{{ number_format($userStory->estimated_hours, 1) }}h</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Current Status:</span>
                        <span class="rounded-full bg-yellow-400 px-2 py-0.5 font-bold text-slate-900 text-[9px] uppercase">{{ $userStory->status }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
