@extends('layouts.app')

@section('title', 'Matrix Configuration | SkyPlanner')

@section('content')
    <style>
        .catalogs-parallax { perspective: 2000px; }
        .card-catalog-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4);
        }
        .dark .card-catalog-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-catalog-elite:hover {
            transform: translateY(-12px) rotateX(2deg);
            box-shadow: 0 40px 80px -20px rgba(217, 70, 239, 0.2);
            border-color: var(--fuchsia-neon);
        }

        /* Diverse Gradients for Matrix Cards */
        .cat-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.1) 0%, #ffffff 100%); }
        .cat-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.1) 0%, #ffffff 100%); }
        .cat-grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.1) 0%, #ffffff 100%); }

        .dark .cat-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.15) 0%, #0f172a 100%); }
        .dark .cat-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, #0f172a 100%); }
        .dark .cat-grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(217, 70, 239, 0.2) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-catalog-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <!-- Header Section -->
    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Matrix <span class="text-fuchsia-600">Config</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Global Core Parameter Synchronization</p>
            </div>
        </div>
    </div>

    <!-- Catalogs Grid -->
    <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-3 catalogs-parallax">
        @php
            $catalogs = [
                ['name' => 'Requirement Scopes', 'data' => $scopes, 'route' => 'catalogs.scope', 'icon' => 'M4 6h16M4 12h16M4 18h7', 'has_color' => true],
                ['name' => 'Priority Matrix', 'data' => $priorities, 'route' => 'catalogs.priority', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'has_color' => true],
                ['name' => 'Task Categories', 'data' => $taskTypes, 'route' => 'catalogs.task-type', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2', 'has_color' => false],
                ['name' => 'Tactical Status', 'data' => $taskStatuses, 'route' => 'catalogs.task-status', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'has_color' => false],
                ['name' => 'Time Box Units', 'data' => $timeBoxes, 'route' => 'catalogs.time-box', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-12 0 9 9 0 0112 0z', 'has_color' => false],
            ];
        @endphp

        @foreach($catalogs as $index => $catalog)
            @php $cGrad = 'cat-grad-' . (($index % 3) + 1); @endphp
            <div class="card-catalog-elite {{ $cGrad }} group rounded-[4rem] p-1 animate__animated animate__fadeInUp shadow-2xl"
                 style="animation-delay: {{ $index * 0.1 }}s"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                <div class="glow-cursor"></div>
                <div class="rounded-[3.8rem] h-full w-full p-10 relative z-10 overflow-hidden flex flex-col">

                    <div class="flex items-center gap-5 mb-10">
                        <div class="h-14 w-14 bg-slate-950 rounded-2xl flex items-center justify-center text-fuchsia-500 shadow-3xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $catalog['icon'] }}" /></svg>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tighter italic leading-none">{{ $catalog['name'] }}</h2>
                    </div>

                    <div class="space-y-4 mb-12 flex-1">
                        @forelse($catalog['data'] as $item)
                            <div class="flex items-center justify-between p-5 rounded-2xl bg-white/60 dark:bg-white/5 border border-white dark:border-white/10 group/item hover:border-fuchsia-500/40 transition-all shadow-sm">
                                <div class="flex items-center gap-4">
                                    @if($catalog['has_color'])
                                        <div class="h-5 w-5 rounded-full shadow-2xl border-2 border-white dark:border-slate-900" style="background-color: {{ $item->color ?? '#64748b' }}"></div>
                                    @endif
                                    <span class="text-sm font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">{{ $item->name }}</span>
                                </div>
                                <form action="{{ route($catalog['route'].'.destroy', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="opacity-0 group-hover/item:opacity-100 text-rose-500 hover:scale-125 transition-all p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs font-black text-slate-300 uppercase text-center py-10 tracking-[0.3em] italic">System Void</p>
                        @endforelse
                    </div>

                    <!-- FORM MODULE -->
                    <form action="{{ route($catalog['route'].'.store') }}" method="POST" class="pt-8 border-t border-slate-100 dark:border-white/5">
                        @csrf
                        <div class="flex flex-col gap-4">
                            <div class="flex gap-3">
                                <input type="text" name="name" placeholder="IDENTIFIER..." required
                                       class="flex-1 rounded-2xl border-0 bg-slate-100 dark:bg-white/5 px-6 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-fuchsia-500 outline-none uppercase tracking-widest shadow-inner">
                                @if($catalog['has_color'])
                                    <input type="color" name="color" value="#d946ef" class="h-[60px] w-16 rounded-2xl border-0 bg-slate-100 dark:bg-white/5 cursor-pointer p-1 shadow-inner">
                                @endif
                            </div>
                            @if(str_contains($catalog['route'], 'priority'))
                                <input type="number" name="weight" placeholder="SYSTEM WEIGHT..." class="w-full rounded-2xl border-0 bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black uppercase shadow-inner">
                            @endif
                            @if(str_contains($catalog['route'], 'time-box'))
                                <input type="number" name="hours" placeholder="HOUR NODE..." step="0.5" class="w-full rounded-2xl border-0 bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black uppercase shadow-inner">
                            @endif
                            <button type="submit" class="w-full py-5 rounded-2xl bg-fuchsia-600 text-white text-[10px] font-black uppercase tracking-[0.3em] shadow-xl hover:bg-slate-900 transition-all">
                                Commit Matrix Node
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
