@extends('layouts.app')

@section('title', 'Sprints Stream | SkyPlanner')

@section('content')
    <style>
        .sprints-parallax { perspective: 2000px; }
        .card-sprint-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        .dark .card-sprint-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-sprint-elite:hover {
            transform: translateY(-15px) rotateX(4deg);
            box-shadow: 0 40px 80px -20px rgba(217, 70, 239, 0.2);
            border-color: var(--fuchsia-neon);
        }

        /* Directional Gradients: Left to Right for Sprints */
        .sprint-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.15) 0%, #ffffff 100%); }
        .sprint-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, #ffffff 100%); }

        .dark .sprint-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.2) 0%, #0f172a 100%); }
        .dark .sprint-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(217, 70, 239, 0.3) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-sprint-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <!-- Header Section -->
    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Sprints <span class="text-fuchsia-600">Stream</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Operational Execution Cycles</p>
            </div>
        </div>
        <a href="{{ route('sprints.create') }}" class="px-10 py-5 bg-gradient-to-r from-fuchsia-600 to-rose-600 rounded-3xl text-[11px] font-black text-white uppercase tracking-widest shadow-2xl hover:scale-105 transition-all">
            + Initiate Sprint
        </a>
    </div>

    <!-- Sprints Grid -->
    <div class="grid gap-12 lg:grid-cols-2 sprints-parallax">
        @forelse ($sprints as $index => $sprint)
            @php $grad = 'sprint-grad-' . (($index % 2) + 1); @endphp
            <div class="card-sprint-elite {{ $grad }} group rounded-[4rem] p-1 animate__animated animate__fadeInUp shadow-2xl"
                 style="animation-delay: {{ $index * 0.1 }}s"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                <div class="glow-cursor"></div>
                <div class="rounded-[3.8rem] h-full w-full p-12 relative z-10 overflow-hidden">

                    <!-- Actions Overlay -->
                    <div class="absolute top-10 right-10 flex gap-4 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                        <a href="{{ route('reports.sprint', $sprint->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-fuchsia-600 hover:scale-110 transition-all" title="Analytics">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </a>
                        <a href="{{ route('sprints.edit', $sprint->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-slate-400 hover:text-fuchsia-600 hover:scale-110 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                        </a>
                    </div>

                    <div class="mb-10">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="h-3 w-3 rounded-full {{ $sprint->status == 'Active' ? 'bg-fuchsia-500 animate-pulse shadow-[0_0_15px_fuchsia]' : 'bg-slate-300' }}"></div>
                            <span class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-400">{{ $sprint->status }} Node</span>
                        </div>
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-fuchsia-500 mb-2">{{ $sprint->release->project->name }}</p>
                        <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter leading-none group-hover:text-fuchsia-600 transition-colors uppercase italic">{{ $sprint->title }}</h2>
                    </div>

                    <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic line-clamp-3 mb-16">"{{ $sprint->description ?: 'Mission execution cycle in progress.' }}"</p>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 pt-12 border-t-2 border-slate-100 dark:border-white/5">
                        <div class="bg-slate-50 dark:bg-white/5 p-4 rounded-3xl text-center border border-slate-100 dark:border-white/5 shadow-inner">
                            <p class="text-[9px] font-black text-slate-300 uppercase mb-1">Stories</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white italic font-mono">{{ $sprint->user_stories_count }}</p>
                        </div>
                        <div class="col-span-2 bg-slate-900 rounded-3xl p-6 flex items-center justify-between text-white shadow-3xl border-b-4 border-fuchsia-500">
                            <div>
                                <p class="text-[8px] font-black text-white/40 uppercase mb-1">Cycle Window</p>
                                <p class="text-sm font-black text-white uppercase">{{ $sprint->start_date?->format('M d') }} - {{ $sprint->end_date?->format('M d, Y') }}</p>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-12 0 9 9 0 0112 0z" /></svg>
                        </div>
                    </div>

                    <!-- BOTÓN KANBAN -->
                    <div class="mt-12">
                        <a href="{{ url('/sprint-kanban/' . $sprint->id) }}" class="w-full block py-6 rounded-[2rem] bg-slate-900 text-white text-center text-[10px] font-black uppercase tracking-[0.5em] shadow-3xl hover:bg-fuchsia-600 transition-all">
                            Launch Tactical Kanban
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-40 text-center uppercase text-slate-300 font-black tracking-widest italic">No Cycle Streams Detected</div>
        @endforelse
    </div>
@endsection
