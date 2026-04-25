@extends('layouts.app')

@section('title', 'Task: ' . $task->title)

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex-1">
            <div class="flex items-center gap-3">
                <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-black uppercase text-sky-600 border border-sky-200 tracking-widest">{{ $task->type }}</span>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $task->title }}</h1>
            </div>
            <p class="mt-2 text-sm text-slate-500 font-medium">
                Under Story: <span class="text-slate-900 font-bold underline decoration-sky-500/30">{{ $task->userStory?->title }}</span>
                <span class="mx-3 text-slate-300">|</span>
                Assignee: <span class="text-slate-700 font-bold">{{ $task->assignee?->first_name ?? 'Unassigned' }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('tasks.edit', $task) }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 active:scale-95">Edit Task</a>
            <a href="{{ route('backlog.index') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">Back</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-4">Task Description</h2>
                <div class="text-slate-700 leading-relaxed bg-slate-50/50 p-4 rounded-xl border border-slate-100">
                    {{ $task->description ?: 'No detailed description provided.' }}
                </div>

                <div class="mt-8 grid grid-cols-3 gap-6 text-center border-t border-slate-100 pt-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">Status</p>
                        <span class="text-lg font-black text-slate-900 uppercase">{{ $task->status }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">Estimated</p>
                        <span class="text-lg font-black text-slate-900 font-mono">{{ number_format($task->estimated_hours, 1) }}h</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">Worked</p>
                        <span class="text-lg font-black {{ $task->hoursWorked->sum('hours') > $task->estimated_hours ? 'text-red-600' : 'text-emerald-600' }} font-mono">
                            {{ number_format($task->hoursWorked->sum('hours'), 1) }}h
                        </span>
                    </div>
                </div>
            </section>

            <!-- Task Attachments -->
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-6">Task Deliverables & Files ({{ $task->attachments->count() }})</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @forelse($task->attachments as $file)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between group hover:border-sky-300 transition">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <div class="bg-white h-10 w-10 rounded-full flex items-center justify-center text-sky-600 shrink-0 shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <div class="truncate">
                                    <p class="text-xs font-bold text-slate-800 truncate" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                                    <p class="text-[9px] text-slate-400 uppercase font-black">{{ number_format($file->size / 1024, 1) }} KB • by {{ $file->user->first_name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('task-attachments.download', $file) }}" class="text-sky-600 hover:text-sky-800 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                </a>
                                @if($file->user_id === auth()->id() || auth()->user()->is_super_admin)
                                    <form action="{{ route('task-attachments.destroy', $file) }}" method="POST">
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
                        <div class="col-span-full py-6 text-center text-xs text-slate-400 italic">No files attached to this task.</div>
                    @endforelse
                </div>
            </section>

            <!-- Hours Log Histoy -->
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-6">Time Tracking Logs</h2>
                <div class="space-y-4">
                    @foreach($task->hoursWorked as $log)
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="bg-white h-10 w-10 rounded-full flex items-center justify-center font-bold text-sky-600 shadow-sm border border-slate-100 text-xs">
                                    {{ substr($log->user->first_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $log->hours }} hours recorded</p>
                                    <p class="text-[10px] text-slate-500 font-medium">by {{ $log->user->first_name }} on {{ $log->work_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <!-- Upload Panel -->
            <div class="glass-panel p-6 bg-sky-600 text-white shadow-xl">
                <h3 class="text-sm font-black uppercase tracking-widest text-white mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0l-4 4m4-4v12" /></svg>
                    Attach Task File
                </h3>
                <form action="{{ route('task-attachments.store', $task) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/60 mb-2">Select Document/Image</label>
                        <input type="file" name="attachment" required
                               class="w-full text-xs text-white/80 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-white file:text-sky-600 hover:file:bg-sky-50 cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/60 mb-2">Comment</label>
                        <textarea name="comment" rows="2" class="w-full rounded-xl bg-white/10 border border-white/20 px-4 py-3 text-white focus:border-white/40 focus:outline-none focus:ring-0 transition text-xs"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-white py-4 font-black uppercase tracking-widest text-xs text-sky-600 transition hover:bg-sky-50 shadow-lg active:scale-[0.98]">
                        Upload File
                    </button>
                </form>
            </div>

            <!-- Time Log Panel -->
            <div class="glass-panel p-6 bg-slate-900 text-white shadow-xl">
                <h3 class="text-sm font-black uppercase tracking-widest text-sky-400 mb-6">Log Worked Hours</h3>
                <form action="{{ route('hours-worked.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Hours</label>
                        <input type="number" name="hours" step="0.5" min="0.5" required class="w-full rounded-xl bg-white/10 border border-white/20 px-4 py-3 text-white focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Date</label>
                        <input type="date" name="work_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl bg-white/10 border border-white/20 px-4 py-3 text-white focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 transition">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-sky-600 py-4 font-black uppercase tracking-widest text-xs transition hover:bg-sky-500 shadow-lg active:scale-[0.98]">
                        Save Log
                    </button>
                </form>
            </div>
        </aside>
    </div>
@endsection
