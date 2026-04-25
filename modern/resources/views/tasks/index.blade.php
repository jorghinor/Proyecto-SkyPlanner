@extends('layouts.app')

@section('title', 'Tasks Management | SkyPlanner')

@section('content')
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-gradient-to-br from-slate-900 to-slate-800 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic">Tactical <span class="text-fuchsia-600">Tasks</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Micro-Operation Control Unit</p>
            </div>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn-3d rounded-3xl bg-slate-900 px-10 py-5 text-[11px] font-black text-white uppercase tracking-[0.2em] shadow-xl active:scale-95">
            + Assign Task
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <section class="mb-12 p-1 bg-gradient-to-r from-slate-900 via-fuchsia-600 to-slate-800 rounded-[3rem] shadow-[0_0_40px_rgba(0,0,0,0.1)] animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-6">
            <form action="{{ route('tasks.index') }}" method="GET" class="flex flex-wrap items-end gap-6 text-white">
                <div class="flex-1 min-w-[300px] space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 ml-2">Identify Task</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search by title or mission details..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 transition-all shadow-inner">
                        <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-fuchsia-400 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </button>
                    </div>
                </div>
                <div class="w-full sm:w-48 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 ml-2">Project</label>
                    <select name="project_id" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 transition-all shadow-inner appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Streams</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }} class="bg-slate-900">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-48 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 ml-2">Status Node</label>
                    <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 transition-all shadow-inner appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Nodes</option>
                        <option value="To Do" {{ $selectedStatus == 'To Do' ? 'selected' : '' }} class="bg-slate-900">To Do</option>
                        <option value="In Progress" {{ $selectedStatus == 'In Progress' ? 'selected' : '' }} class="bg-slate-900">In Progress</option>
                        <option value="Done" {{ $selectedStatus == 'Done' ? 'selected' : '' }} class="bg-slate-900">Done</option>
                    </select>
                </div>
                @if($search || $selectedStatus || $selectedProjectId)
                    <a href="{{ route('tasks.index') }}" class="h-[52px] px-6 rounded-2xl bg-white/10 flex items-center justify-center text-[10px] font-black uppercase tracking-widest text-slate-400 hover:bg-fuchsia-600 hover:text-white transition-all">Clear</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Tasks Grid -->
    <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-3">
        @forelse($tasks as $task)
            <div class="card-3d group relative rounded-[3rem] bg-slate-900 p-1 overflow-hidden shadow-2xl">
                <div class="rounded-[2.8rem] h-full w-full bg-gradient-to-l from-fuchsia-900/10 to-slate-900 p-10 relative">
                    <div class="flex justify-between items-start mb-6">
                        <span class="px-4 py-1.5 rounded-xl bg-white/5 text-fuchsia-400 text-[9px] font-black uppercase tracking-widest border border-white/5">{{ $task->type }}</span>
                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                            <a href="{{ route('tasks.edit', $task) }}" class="h-8 w-8 rounded-lg bg-white/5 flex items-center justify-center text-white hover:bg-fuchsia-600 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                            </a>
                        </div>
                    </div>

                    <h3 class="text-xl font-black text-white mb-4 line-clamp-2">{{ $task->title }}</h3>
                    <p class="text-[10px] text-slate-500 font-bold mb-8 italic">Story: {{ Str::limit($task->userStory?->title, 40) }}</p>

                    <div class="flex items-center justify-between border-t border-white/5 pt-8 mt-auto">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-fuchsia-500 to-rose-600 flex items-center justify-center font-black text-xs text-white shadow-lg shadow-fuchsia-500/20">
                                {{ substr($task->assignee?->username ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-[8px] font-black text-white/30 uppercase tracking-widest leading-none mb-1">Operator</p>
                                <p class="text-xs font-bold text-white">{{ $task->assignee?->username ?? 'Standby' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[8px] font-black text-white/30 uppercase tracking-widest leading-none mb-1">Load</p>
                            <p class="text-lg font-black text-fuchsia-500 font-mono italic">{{ number_format($task->estimated_hours, 1) }}h</p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-2xl font-black text-slate-800 uppercase tracking-widest opacity-20">No tactical nodes active</p>
            </div>
        @endforelse
    </div>

    <!-- Paginator -->
    <div class="mt-12 px-4">
        {{ $tasks->links() }}
    </div>
@endsection
