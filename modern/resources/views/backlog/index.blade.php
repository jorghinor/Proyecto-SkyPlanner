@extends('layouts.app')

@section('title', 'Backlog Intelligence | SkyPlanner')

@section('content')
    <style>
        .backlog-parallax { perspective: 2000px; }

        .card-elite-vibrant {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5);
        }
        .dark .card-elite-vibrant { border-color: rgba(255,255,255,0.05); }

        .card-elite-vibrant:hover {
            transform: translateY(-12px) rotateX(3deg);
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.7);
            border-color: var(--fuchsia-neon);
        }

        .grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.2) 0%, #ffffff 100%); }
        .grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, #ffffff 100%); }
        .grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.2) 0%, #ffffff 100%); }
        .grad-4 { background: linear-gradient(90deg, rgba(245, 158, 11, 0.2) 0%, #ffffff 100%); }

        .dark .grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.25) 0%, #0f172a 100%); }
        .dark .grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.25) 0%, #0f172a 100%); }
        .dark .grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.25) 0%, #0f172a 100%); }
        .dark .grad-4 { background: linear-gradient(90deg, rgba(245, 158, 11, 0.25) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(255,255,255,0.4) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-elite-vibrant:hover .glow-cursor { opacity: 1; }

        /* Ultra-Slim Transparent Glass Tooltip */
        .user-tooltip {
            position: fixed;
            z-index: 9999;
            width: 170px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px) saturate(180%);
            border: 1.5px solid rgba(217, 70, 239, 0.4);
            border-radius: 2rem;
            padding: 1.2rem;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translate(-50%, 10px) scale(0.8);
            box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.6), 0 0 20px rgba(217, 70, 239, 0.1);
        }

        .tooltip-visible {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translate(-50%, -115%) scale(1) !important;
        }

        .tooltip-fuchsia {
            color: #d946ef;
            font-weight: 900;
            text-shadow: 0 0 12px rgba(217, 70, 239, 0.4);
        }
    </style>

    <!-- Header Section -->
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Backlog <span class="text-fuchsia-600">Analytics</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Operational Flow Control</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('reports.backlog.pdf', ['project_id' => $selectedProjectId]) }}" class="px-8 py-4 bg-slate-900 text-white rounded-2xl text-[11px] font-black uppercase tracking-widest shadow-2xl flex items-center gap-3 hover:bg-slate-800 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                PDF LOG
            </a>
            <a href="{{ route('tasks.create') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl text-[11px] font-black uppercase tracking-widest shadow-2xl hover:bg-indigo-700 transition-all hover:scale-105">
                + New Task
            </a>
            <a href="{{ route('user-stories.create', ['project_id' => $selectedProjectId]) }}" class="px-8 py-4 bg-gradient-to-r from-fuchsia-600 to-indigo-600 text-white rounded-2xl text-[11px] font-black uppercase tracking-widest shadow-2xl hover:scale-105 transition-all">
                + New Story
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <section class="mb-16 p-1 bg-gradient-to-r from-fuchsia-500 via-indigo-600 to-emerald-500 rounded-[3rem] shadow-2xl animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-8 text-white">
            <form action="{{ route('backlog.index') }}" method="GET" class="flex flex-wrap items-end gap-8">
                <div class="flex-1 min-w-[300px] space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 ml-2">Project Mission Stream</label>
                    <select name="project_id" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Project Datastreams</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }} class="bg-slate-900">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-64 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-rose-400 ml-2">Lifecycle Node</label>
                    <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-rose-500 appearance-none pointer">
                        <option value="" class="bg-slate-900">All Status Nodes</option>
                        <option value="To Do" {{ $selectedStatus == 'To Do' ? 'selected' : '' }} class="bg-slate-900">To Do</option>
                        <option value="In Progress" {{ $selectedStatus == 'In Progress' ? 'selected' : '' }} class="bg-slate-900">In Progress</option>
                        <option value="Done" {{ $selectedStatus == 'Done' ? 'selected' : '' }} class="bg-slate-900">Done</option>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <!-- Analytics Charts -->
    <div class="mb-16">
        <div class="architect-glass rounded-[4rem] p-12 shadow-3xl bg-white dark:bg-slate-900 border border-white dark:border-white/5">
            <h2 class="text-xl font-black text-slate-900 dark:text-white tracking-tight mb-10 flex items-center gap-4">
                <span class="h-3 w-3 rounded-full bg-fuchsia-500 animate-pulse shadow-[0_0_15px_fuchsia]"></span>
                Operator Workload Analysis
            </h2>
            <div class="h-[350px] w-full">
                <canvas id="workloadChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid gap-12 xl:grid-cols-[1.2fr_0.8fr] backlog-parallax">
        <!-- USER STORIES LIST -->
        <article class="space-y-10 animate__animated animate__fadeInLeft">
            <h2 class="text-4xl font-black text-slate-900 dark:text-white px-6 tracking-tighter italic uppercase">Requirement <span class="text-fuchsia-600">Stream</span></h2>
            <div class="space-y-10">
                @foreach ($stories as $index => $story)
                    @php $grad = 'grad-' . (($index % 4) + 1); @endphp
                    <div class="card-elite-vibrant {{ $grad }} group rounded-[4rem] p-1 shadow-2xl"
                         @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                        <div class="glow-cursor"></div>
                        <div class="rounded-[3.8rem] h-full w-full bg-white/95 dark:bg-slate-950 p-12 relative z-10 overflow-hidden">
                            <!-- User Story Actions -->
                            <div class="absolute top-10 right-10 flex gap-3 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                                <a href="{{ route('user-stories.edit', $story->id) }}" class="h-10 w-10 rounded-xl bg-white shadow-xl flex items-center justify-center text-slate-400 hover:text-fuchsia-600 hover:scale-110 transition-all border border-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                                </a>
                                <form action="{{ route('user-stories.destroy', $story->id) }}" method="POST" onsubmit="return confirm('Destroy requirement node?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="h-10 w-10 rounded-xl bg-white shadow-xl flex items-center justify-center text-rose-400 hover:text-rose-600 hover:scale-110 transition-all border border-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                    </button>
                                </form>
                            </div>

                            <div class="flex justify-between items-start mb-10">
                                <span class="px-6 py-2 rounded-2xl bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest shadow-xl">{{ $story->status }}</span>
                                <span class="px-6 py-2 rounded-2xl border-2 border-fuchsia-500/30 text-fuchsia-600 text-[10px] font-black uppercase tracking-widest bg-white/10 shadow-inner">{{ $story->priority ?? 'MEDIUM' }}</span>
                            </div>

                            <h3 class="text-4xl font-black text-slate-900 dark:text-white mb-6 group-hover:text-fuchsia-600 transition-colors italic uppercase leading-none">{{ $story->title }}</h3>
                            <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic mb-12 line-clamp-2 uppercase tracking-wide">"{{ $story->description }}"</p>

                            <div class="flex items-center justify-between pt-10 border-t border-black/5 dark:border-white/5">
                                <div class="flex items-center gap-5">
                                    <div class="relative group/agent"
                                         x-data="{ showTooltip: false, x: 0, y: 0 }"
                                         @mouseenter="showTooltip = true; const rect = $el.getBoundingClientRect(); x = rect.left + (rect.width/2); y = rect.top;"
                                         @mouseleave="showTooltip = false">

                                        <div class="h-14 w-14 rounded-2xl bg-fuchsia-600 flex items-center justify-center text-white font-black text-lg shadow-2xl overflow-hidden border-2 border-white/20 hover:z-50 transition-all">
                                            @if($story->owner?->profile_photo_path)<img src="{{ Storage::url($story->owner->profile_photo_path) }}" class="h-full w-full object-cover">@else{{ substr($story->owner?->username ?? '?', 0, 1) }}@endif
                                        </div>

                                        <!-- Ultra-Slim Teleported Tooltip Modal -->
                                        <template x-teleport="body">
                                            <div x-show="showTooltip"
                                                 class="user-tooltip"
                                                 :class="showTooltip ? 'tooltip-visible' : ''"
                                                 :style="`left: ${x}px; top: ${y}px;`"
                                                 x-transition:enter="animate__animated animate__zoomIn animate__faster"
                                                 x-transition:leave="animate__animated animate__zoomOut animate__faster">
                                                <div class="flex flex-col items-center text-center">
                                                    <div class="h-14 w-14 rounded-[1rem] border-2 border-fuchsia-500 mb-3 overflow-hidden shadow-2xl">
                                                        @if($story->owner?->profile_photo_path)<img src="{{ Storage::url($story->owner->profile_photo_path) }}" class="h-full w-full object-cover">@else<div class="h-full w-full flex items-center justify-center bg-white/10 text-fuchsia-500 font-black text-xs">{{ substr($story->owner?->username ?? '?', 0, 1) }}</div>@endif
                                                    </div>
                                                    <h4 class="tooltip-fuchsia text-xs uppercase tracking-widest mb-1">{{ $story->owner?->username ?? 'AI Core' }}</h4>
                                                    <p class="tooltip-fuchsia opacity-80 text-[9px] italic mb-4">{{ $story->owner?->first_name }} {{ $story->owner?->last_name }}</p>
                                                    <span class="px-3 py-1 rounded-full bg-fuchsia-600 text-white text-[7px] font-black uppercase tracking-[0.1em] shadow-lg">
                                                        {{ $story->owner?->roles->first()?->name ?? 'Field Agent' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">Operator</p>
                                        <p class="text-xs font-black text-slate-900 dark:text-white uppercase">{{ $story->owner?->username ?? 'AI Core' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-[9px] font-black text-slate-300 uppercase mb-1 italic">Computational Load</p>
                                    <p class="text-3xl font-black text-slate-900 dark:text-white italic font-mono">{{ number_format($story->estimated_hours, 1) }}h</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <!-- TASKS LIST (RIGHT COLUMN) -->
        <aside class="space-y-10 animate__animated animate__fadeInRight">
            <h2 class="text-4xl font-black text-slate-900 dark:text-white px-6 tracking-tighter italic uppercase">Tactical <span class="text-indigo-600">Nodes</span></h2>
            <div class="space-y-8">
                @foreach ($tasks as $index => $task)
                    @php $tGrad = 'grad-' . (($index % 4) + 1); @endphp
                    <div class="card-elite-vibrant {{ $tGrad }} rounded-[3.5rem] p-10 group relative overflow-hidden shadow-2xl"
                         @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                        <div class="glow-cursor"></div>
                        <div class="relative z-10">
                            <!-- Task Actions -->
                            <div class="absolute top-0 right-0 flex gap-3 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="h-10 w-10 rounded-xl bg-white shadow-xl flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:scale-110 transition-all border border-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                                </a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Extract tactical node?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="h-10 w-10 rounded-xl bg-white shadow-xl flex items-center justify-center text-rose-400 hover:text-rose-600 hover:scale-110 transition-all border border-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                    </button>
                                </form>
                            </div>

                            <div class="flex justify-between items-start mb-8">
                                <span class="text-[9px] font-black text-fuchsia-500 uppercase tracking-[0.3em]">{{ $task->type }}</span>
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest italic shadow-sm bg-white/5 px-3 py-1 rounded-full border border-white/10">{{ $task->status }}</span>
                            </div>
                            <h4 class="text-2xl font-black text-slate-900 dark:text-white mb-4 group-hover:text-indigo-500 transition-colors uppercase italic leading-tight">{{ $task->title }}</h4>
                            <p class="text-[10px] text-slate-500 font-bold mb-10 uppercase tracking-widest opacity-60 leading-relaxed">{{ Str::limit($task->userStory?->title, 50) }}</p>
                            <div class="flex items-center justify-between pt-6 border-t border-black/5 dark:border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="relative group/agent"
                                         x-data="{ showTooltip: false, x: 0, y: 0 }"
                                         @mouseenter="showTooltip = true; const rect = $el.getBoundingClientRect(); x = rect.left + (rect.width/2); y = rect.top;"
                                         @mouseleave="showTooltip = false">

                                        <div class="h-12 w-12 rounded-2xl bg-slate-900 border border-white/10 flex items-center justify-center text-white font-black text-xs shadow-2xl overflow-hidden hover:z-50 transition-all">
                                            @if($task->assignee?->profile_photo_path)<img src="{{ Storage::url($task->assignee->profile_photo_path) }}" class="h-full w-full object-cover">@else{{ substr($task->assignee?->username ?? '?', 0, 1) }}@endif
                                        </div>

                                        <!-- Ultra-Slim Teleported Tooltip Modal -->
                                        <template x-teleport="body">
                                            <div x-show="showTooltip"
                                                 class="user-tooltip"
                                                 :class="showTooltip ? 'tooltip-visible' : ''"
                                                 :style="`left: ${x}px; top: ${y}px;`"
                                                 x-transition:enter="animate__animated animate__zoomIn animate__faster"
                                                 x-transition:leave="animate__animated animate__zoomOut animate__faster">
                                                <div class="flex flex-col items-center text-center">
                                                    <div class="h-14 w-14 rounded-[1rem] border-2 border-fuchsia-500 mb-3 overflow-hidden shadow-2xl">
                                                        @if($task->assignee?->profile_photo_path)<img src="{{ Storage::url($task->assignee->profile_photo_path) }}" class="h-full w-full object-cover">@else<div class="h-full w-full flex items-center justify-center bg-white/10 text-fuchsia-500 font-black text-xs">{{ substr($task->assignee?->username ?? '?', 0, 1) }}</div>@endif
                                                    </div>
                                                    <h4 class="tooltip-fuchsia text-xs uppercase tracking-widest mb-1">{{ $task->assignee?->username ?? 'UNSET' }}</h4>
                                                    <p class="tooltip-fuchsia opacity-80 text-[9px] italic mb-4">{{ $task->assignee?->first_name }} {{ $task->assignee?->last_name }}</p>
                                                    <span class="px-3 py-1 rounded-full bg-fuchsia-600 text-white text-[7px] font-black uppercase tracking-[0.1em] shadow-lg">
                                                        {{ $task->assignee?->roles->first()?->name ?? 'Field Agent' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $task->assignee?->username ?? 'UNSET' }}</span>
                                </div>
                                <span class="text-lg font-black text-fuchsia-600 font-mono italic">{{ number_format($task->estimated_hours, 1) }}h</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>

    @php
        $chartData = \App\Models\Task::query()
            ->join('users', 'tasks.assignee_id', '=', 'users.id')
            ->select('users.username', \Illuminate\Support\Facades\DB::raw('SUM(tasks.estimated_hours) as total_hours'))
            ->when($selectedProjectId, function($q) use ($selectedProjectId) {
                $q->whereHas('userStory', fn($sq) => $sq->where('project_id', $selectedProjectId));
            })
            ->groupBy('users.username')
            ->get();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Chart(document.getElementById('workloadChart'), {
                type: 'bar',
                data: {
                    labels: @json($chartData->pluck('username')),
                    datasets: [{
                        label: 'Workload Hours',
                        data: @json($chartData->pluck('total_hours')),
                        backgroundColor: '#d946ef',
                        borderWidth: 0,
                        barThickness: 45
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' }, ticks: { font: { weight: 'bold' } } },
                        x: { grid: { display: false }, ticks: { font: { weight: 'bold' } } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
@endsection
