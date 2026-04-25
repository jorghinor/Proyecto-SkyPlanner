@extends('layouts.app')

@section('title', 'Releases Hub | SkyPlanner')

@section('content')
    <style>
        .releases-parallax { perspective: 2000px; }
        .card-release-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        .dark .card-release-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-release-elite:hover {
            transform: translateY(-15px) rotateX(4deg);
            box-shadow: 0 40px 80px -20px rgba(79, 70, 229, 0.2);
            border-color: #6366f1;
        }

        /* Directional Gradients: Left to Right */
        .release-grad-1 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, #ffffff 100%); }
        .release-grad-2 { background: linear-gradient(90deg, rgba(79, 70, 229, 0.15) 0%, #ffffff 100%); }

        .dark .release-grad-1 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, #0f172a 100%); }
        .dark .release-grad-2 { background: linear-gradient(90deg, rgba(79, 70, 229, 0.2) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(99, 102, 241, 0.3) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-release-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <!-- Header Section -->
    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 012-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Release <span class="text-indigo-600">Hub</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Strategic Roadmap Deployment</p>
            </div>
        </div>
        <a href="{{ route('releases.create') }}" class="px-10 py-5 bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-3xl text-[11px] font-black text-white uppercase tracking-widest shadow-2xl hover:scale-105 transition-all">
            + Plan New Release
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <section class="mb-16 p-1 bg-gradient-to-r from-indigo-500 via-indigo-600 to-fuchsia-500 rounded-[3rem] shadow-2xl animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-6">
            <form action="{{ route('releases.index') }}" method="GET" class="flex flex-wrap items-end gap-6 text-white">
                <div class="flex-1 min-w-[300px] space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 ml-2">Search Releases</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search deployment identifier..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>
                <div class="w-full sm:w-64 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 ml-2">Project Node</label>
                    <select name="project_id" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-indigo-500 appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Nodes</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }} class="bg-slate-900">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </section>

    <!-- Releases Grid -->
    <div class="grid gap-12 lg:grid-cols-2 releases-parallax">
        @forelse($releases as $index => $release)
            @php $grad = 'release-grad-' . (($index % 2) + 1); @endphp
            <div class="card-release-elite {{ $grad }} group rounded-[4rem] p-1 animate__animated animate__fadeInUp shadow-2xl"
                 style="animation-delay: {{ $index * 0.1 }}s"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                <div class="glow-cursor"></div>
                <div class="rounded-[3.8rem] h-full w-full p-12 relative z-10 overflow-hidden">

                    <!-- Actions Overlay (RESTORED) -->
                    <div class="absolute top-10 right-10 flex gap-4 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                        <a href="{{ route('reports.release', $release->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-indigo-600 hover:scale-110 transition-all" title="Analytics">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </a>
                        <a href="{{ route('releases.edit', $release->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:scale-110 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                        </a>
                    </div>

                    <div class="mb-10">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-indigo-500 mb-2">{{ $release->project->name }}</p>
                        <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter leading-none group-hover:text-indigo-600 transition-colors uppercase italic">{{ $release->name }}</h2>
                    </div>

                    <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic line-clamp-3 mb-16 uppercase tracking-wider">"{{ $release->description ?: 'Mission Deployment Pending Description.' }}"</p>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 pt-12 border-t-2 border-slate-100 dark:border-white/5">
                        <div class="bg-slate-50 dark:bg-white/5 p-4 rounded-3xl text-center border border-slate-100 dark:border-white/5">
                            <p class="text-[9px] font-black text-slate-300 uppercase mb-1">Sprints</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white italic font-mono">{{ $release->sprints_count }}</p>
                        </div>
                        <div class="col-span-2 bg-slate-900 rounded-3xl p-6 flex items-center justify-between text-white shadow-3xl border-b-4 border-indigo-500">
                            <div>
                                <p class="text-[8px] font-black text-white/40 uppercase mb-1">Target Horizon</p>
                                <p class="text-sm font-black text-white uppercase tracking-widest">{{ $release->end_date?->format('M d, Y') ?? 'UNSET' }}</p>
                            </div>
                            <div class="h-10 w-10 bg-indigo-500/20 rounded-xl flex items-center justify-center text-indigo-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-40 text-center uppercase text-slate-300 font-black tracking-widest italic">No Releases Planned</div>
        @endforelse
    </div>
@endsection
