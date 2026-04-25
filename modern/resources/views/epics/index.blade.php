@extends('layouts.app')

@section('title', 'Epic Management | SkyPlanner')

@section('content')
    <style>
        .epics-parallax { perspective: 2000px; }
        .card-epic-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        .dark .card-epic-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-epic-elite:hover {
            transform: translateY(-15px) rotateX(4deg);
            box-shadow: 0 40px 80px -20px rgba(168, 85, 247, 0.2);
            border-color: #a855f7;
        }

        /* Directional Gradients: Left to Right for Epics */
        .epic-grad-1 { background: linear-gradient(90deg, rgba(168, 85, 247, 0.15) 0%, #ffffff 100%); }
        .epic-grad-2 { background: linear-gradient(90deg, rgba(232, 121, 249, 0.15) 0%, #ffffff 100%); }

        .dark .epic-grad-1 { background: linear-gradient(90deg, rgba(168, 85, 247, 0.2) 0%, #0f172a 100%); }
        .dark .epic-grad-2 { background: linear-gradient(90deg, rgba(232, 121, 249, 0.2) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(168, 85, 247, 0.3) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-epic-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <!-- Header Section -->
    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-purple-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Strategic <span class="text-purple-600">Epics</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">High-Level Objective Stream</p>
            </div>
        </div>
        <a href="{{ route('epics.create') }}" class="px-10 py-5 bg-gradient-to-r from-purple-600 to-fuchsia-600 rounded-3xl text-[11px] font-black text-white uppercase tracking-widest shadow-2xl hover:scale-105 transition-all">
            + Forge New Epic
        </a>
    </div>

    <!-- Epics Grid -->
    <div class="grid gap-12 lg:grid-cols-2 epics-parallax">
        @forelse($epics as $index => $epic)
            @php $grad = 'epic-grad-' . (($index % 2) + 1); @endphp
            <div class="card-epic-elite {{ $grad }} group rounded-[4.5rem] p-1 animate__animated animate__fadeInUp shadow-2xl"
                 style="animation-delay: {{ $index * 0.1 }}s"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                <div class="glow-cursor"></div>
                <div class="rounded-[4.3rem] h-full w-full p-12 relative z-10 overflow-hidden">

                    <!-- Actions Overlay (RESTORED & IMPROVED) -->
                    <div class="absolute top-10 right-10 flex gap-4 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                        <a href="{{ route('reports.epic', $epic->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-purple-600 hover:scale-110 transition-all" title="Analytics">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </a>
                        <a href="{{ route('epics.edit', $epic->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-slate-400 hover:text-purple-600 hover:scale-110 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                        </a>
                    </div>

                    <div class="flex items-start justify-between mb-10">
                        <div>
                            <p class="text-[9px] font-black uppercase tracking-[0.3em] text-purple-500 mb-2">{{ $epic->project->name }}</p>
                            <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter leading-none group-hover:text-purple-600 transition-colors uppercase italic">{{ $epic->name }}</h2>
                        </div>
                        <span class="px-5 py-2 rounded-2xl bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.3em] shadow-lg">{{ $epic->status }}</span>
                    </div>

                    <div class="bg-slate-900/5 dark:bg-white/5 p-6 rounded-[2.5rem] border border-white dark:border-white/10 shadow-inner mb-10">
                        <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic line-clamp-2 uppercase tracking-wide">"{{ $epic->description }}"</p>
                    </div>

                    <!-- PROGRESS MODULE -->
                    @php
                        $total = $epic->userStories->count();
                        $completed = $epic->userStories->where('status', 'Done')->count();
                        $percent = $total > 0 ? round(($completed / $total) * 100) : 0;
                    @endphp
                    <div class="mt-8 p-10 rounded-[3.5rem] bg-slate-900 text-white shadow-3xl relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 h-40 w-40 bg-purple-500/20 blur-3xl"></div>
                        <div class="flex justify-between items-end mb-6 relative z-10">
                            <span class="text-[10px] font-black text-purple-400 uppercase tracking-[0.3em]">Integrity Sync</span>
                            <span class="text-3xl font-black italic">{{ $percent }}%</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-3 relative overflow-hidden">
                            <div class="bg-gradient-to-r from-purple-500 to-fuchsia-500 h-full transition-all duration-[1500ms] shadow-[0_0_20px_#a855f7]" style="width: {{ $percent }}%"></div>
                        </div>
                        <div class="mt-8 flex justify-between items-center text-[10px] font-black uppercase tracking-widest text-slate-500 relative z-10">
                            <span>Nodes: <span class="text-white">{{ $total }}</span></span>
                            <span>Secure: <span class="text-emerald-400">{{ $completed }}</span></span>
                        </div>
                    </div>

                    <div class="mt-12">
                        <a href="{{ route('epics.show', $epic->id) }}" class="w-full block py-6 rounded-[2.2rem] bg-white border-2 border-slate-100 text-slate-900 text-center text-[10px] font-black uppercase tracking-[0.5em] shadow-xl hover:bg-slate-50 transition-all">
                            Breakdown Data Matrix
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-40 text-center uppercase text-slate-300 font-black tracking-widest italic">No Strategic Epics detected</div>
        @endforelse
    </div>
@endsection
