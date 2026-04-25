@extends('layouts.app')

@section('title', 'User Stories | SkyPlanner')

@section('content')
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-gradient-to-br from-fuchsia-500 to-indigo-600 rounded-[1.5rem] shadow-2xl shadow-fuchsia-200 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 00-2-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic">User <span class="text-fuchsia-600">Stories</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Operational Requirements Stream</p>
            </div>
        </div>
        <a href="{{ route('user-stories.create') }}" class="btn-3d rounded-3xl bg-gradient-to-r from-fuchsia-600 to-indigo-600 px-10 py-5 text-[11px] font-black text-white uppercase tracking-[0.2em] shadow-xl active:scale-95">
            + New Requirement
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <section class="mb-12 p-1 bg-gradient-to-r from-fuchsia-500 via-indigo-600 to-rose-500 rounded-[3rem] shadow-[0_0_40px_rgba(217,70,239,0.2)] animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-6">
            <form action="{{ route('user-stories.index') }}" method="GET" class="flex flex-wrap items-end gap-6 text-white">
                <div class="flex-1 min-w-[300px] space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 ml-2">Search Stories</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search by title or description..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 transition-all shadow-inner">
                        <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-fuchsia-400 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </button>
                    </div>
                </div>
                <div class="w-full sm:w-48 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 ml-2">Project</label>
                    <select name="project_id" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }} class="bg-slate-900">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-48 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-rose-400 ml-2">Status Node</label>
                    <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-rose-500 transition-all shadow-inner appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All States</option>
                        <option value="To Do" {{ $selectedStatus == 'To Do' ? 'selected' : '' }} class="bg-slate-900">To Do</option>
                        <option value="In Progress" {{ $selectedStatus == 'In Progress' ? 'selected' : '' }} class="bg-slate-900">In Progress</option>
                        <option value="Done" {{ $selectedStatus == 'Done' ? 'selected' : '' }} class="bg-slate-900">Done</option>
                    </select>
                </div>
                @if($search || $selectedStatus || $selectedProjectId)
                    <a href="{{ route('user-stories.index') }}" class="h-[52px] px-6 rounded-2xl bg-white/10 flex items-center justify-center text-[10px] font-black uppercase tracking-widest text-slate-400 hover:bg-rose-600 hover:text-white transition-all">Reset</a>
                @endif
            </form>
        </div>
    </section>

    <!-- List View Table -->
    <div class="card-3d rounded-[3rem] border-2 border-white bg-white p-1 shadow-2xl overflow-hidden">
        <div class="rounded-[2.8rem] bg-gradient-to-l from-slate-50 to-white p-8 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-fuchsia-100 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">
                        <th class="py-6 px-4">Identifier / Title</th>
                        <th class="py-6 px-4">Project</th>
                        <th class="py-6 px-4 text-center">Status</th>
                        <th class="py-6 px-4 text-center">Owner</th>
                        <th class="py-6 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($userStories as $story)
                        <tr class="group hover:bg-fuchsia-50/30 transition-colors">
                            <td class="py-6 px-4">
                                <a href="{{ route('user-stories.show', $story->id) }}" class="font-black text-slate-900 text-lg tracking-tighter group-hover:text-fuchsia-600 transition-colors">{{ $story->title }}</a>
                                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">ID: {{ $story->id }}</div>
                            </td>
                            <td class="py-6 px-4">
                                <span class="px-3 py-1 rounded-lg bg-slate-100 text-[9px] font-black uppercase text-slate-500 border border-slate-200">{{ $story->project->name }}</span>
                            </td>
                            <td class="py-6 px-4 text-center">
                                <span class="px-3 py-1 rounded-lg {{ $story->status == 'Done' ? 'bg-emerald-100 text-emerald-600 border-emerald-200' : 'bg-fuchsia-100 text-fuchsia-600 border-fuchsia-200' }} text-[9px] font-black uppercase border">{{ $story->status }}</span>
                            </td>
                            <td class="py-6 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="h-8 w-8 rounded-xl bg-slate-200 flex items-center justify-center text-[10px] font-black text-slate-500">
                                        {{ substr($story->owner?->username ?? '?', 0, 1) }}
                                    </div>
                                    <span class="text-xs font-bold text-slate-600">{{ $story->owner?->username ?? 'Unassigned' }}</span>
                                </div>
                            </td>
                            <td class="py-6 px-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('user-stories.edit', $story->id) }}" class="h-10 w-10 rounded-xl bg-white shadow-md flex items-center justify-center text-slate-400 hover:bg-fuchsia-600 hover:text-white transition-all border border-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <p class="text-xl font-black text-slate-300 uppercase tracking-widest">No requirements found matching criteria</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paginator -->
    <div class="mt-12 px-4">
        {{ $userStories->links() }}
    </div>
@endsection
