@extends('layouts.app')

@section('title', 'Projects Mission Control | SkyPlanner')

@section('content')
    <style>
        .projects-parallax { perspective: 2000px; }
        .card-project-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        .dark .card-project-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-project-elite:hover {
            transform: translateY(-15px) rotateX(4deg);
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.3);
            border-color: var(--fuchsia-neon);
        }

        /* Directional Gradients: Left to Right */
        .project-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.15) 0%, #ffffff 100%); }
        .project-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, #ffffff 100%); }
        .project-grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, #ffffff 100%); }

        .dark .project-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.2) 0%, #0f172a 100%); }
        .dark .project-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, #0f172a 100%); }
        .dark .project-grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.2) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(255,255,255,0.4) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-project-elite:hover .glow-cursor { opacity: 1; }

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
    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Mission <span class="text-fuchsia-600">Control</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Strategic Project Portfolio</p>
            </div>
        </div>
        <a href="{{ route('projects.create') }}" class="px-10 py-5 bg-gradient-to-r from-fuchsia-600 to-indigo-600 rounded-3xl text-[11px] font-black text-white uppercase tracking-widest shadow-2xl hover:scale-105 transition-all animate__animated animate__zoomIn">
            + Boot New Project
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <section class="mb-16 p-1 bg-gradient-to-r from-fuchsia-500 via-indigo-600 to-emerald-500 rounded-[3rem] shadow-2xl animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-6">
            <form action="{{ route('projects.index') }}" method="GET" class="flex flex-wrap items-end gap-6 text-white">
                <div class="flex-1 min-w-[300px] space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 ml-2">Search Projects</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search identifier..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 transition-all">
                    </div>
                </div>
                <div class="w-full sm:w-64 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-emerald-400 ml-2">Status Node</label>
                    <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-emerald-500 appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Nodes</option>
                        <option value="Active" {{ $selectedStatus == 'Active' ? 'selected' : '' }} class="bg-slate-900">Active</option>
                        <option value="Completed" {{ $selectedStatus == 'Completed' ? 'selected' : '' }} class="bg-slate-900">Completed</option>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <!-- Projects Grid -->
    <div class="grid gap-12 lg:grid-cols-2 projects-parallax">
        @forelse($projects as $index => $project)
            @php $grad = 'project-grad-' . (($index % 3) + 1); @endphp
            <div class="card-project-elite {{ $grad }} group rounded-[4rem] p-1 animate__animated animate__fadeInUp shadow-2xl"
                 style="animation-delay: {{ $index * 0.1 }}s"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                <div class="glow-cursor"></div>
                <div class="rounded-[3.8rem] h-full w-full p-12 relative z-10 overflow-hidden">

                    <!-- ACTIONS RESTORED -->
                    <div class="absolute top-10 right-10 flex gap-4 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                        <a href="{{ route('projects.edit', $project->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-slate-400 hover:text-fuchsia-600 hover:scale-110 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                        </a>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Destroy data node?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-rose-500 hover:bg-rose-600 hover:text-white transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-start justify-between mb-12">
                        <div class="flex-1">
                            <span class="px-5 py-2 rounded-2xl bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest shadow-xl">{{ $project->status }}</span>
                            <h2 class="text-4xl font-black text-slate-900 dark:text-white mt-8 tracking-tighter leading-none group-hover:text-fuchsia-600 transition-colors italic uppercase">{{ $project->name }}</h2>
                        </div>
                        <div class="flex -space-x-4">
                            @foreach($project->members->take(3) as $member)
                                <div class="relative group/agent"
                                     x-data="{ showTooltip: false, x: 0, y: 0 }"
                                     @mouseenter="showTooltip = true; const rect = $el.getBoundingClientRect(); x = rect.left + (rect.width/2); y = rect.top;"
                                     @mouseleave="showTooltip = false">

                                    <div class="h-14 w-14 rounded-2xl border-4 border-white dark:border-slate-900 bg-slate-800 flex items-center justify-center shadow-2xl overflow-hidden hover:z-50 transition-all">
                                        @if($member->profile_photo_path)<img src="{{ Storage::url($member->profile_photo_path) }}" class="h-full w-full object-cover">@else{{ substr($member->first_name, 0, 1) }}@endif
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
                                                    @if($member->profile_photo_path)<img src="{{ Storage::url($member->profile_photo_path) }}" class="h-full w-full object-cover">@else<div class="h-full w-full flex items-center justify-center bg-white/10 text-fuchsia-500 font-black text-xs">{{ substr($member->first_name, 0, 1) }}</div>@endif
                                                </div>
                                                <h4 class="tooltip-fuchsia text-xs uppercase tracking-widest mb-1">{{ $member->username }}</h4>
                                                <p class="tooltip-fuchsia opacity-80 text-[9px] italic mb-4">{{ $member->first_name }} {{ $member->last_name }}</p>
                                                <span class="px-3 py-1 rounded-full bg-fuchsia-600 text-white text-[7px] font-black uppercase tracking-[0.1em] shadow-lg">
                                                    {{ $member->roles->first()?->name ?? 'Field Agent' }}
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic line-clamp-3 mb-16 uppercase tracking-wider">"{{ $project->description }}"</p>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 pt-12 border-t-2 border-slate-100 dark:border-white/5">
                        <div class="text-center">
                            <p class="text-[9px] font-black text-slate-300 uppercase mb-1">Releases</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white italic">{{ $project->releases_count }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-[9px] font-black text-slate-300 uppercase mb-1">Stories</p>
                            <p class="text-2xl font-black text-fuchsia-600 italic">{{ $project->user_stories_count }}</p>
                        </div>
                        <div class="col-span-2 bg-slate-900 rounded-3xl p-4 flex items-center justify-center gap-4 text-white shadow-2xl border-b-4 border-fuchsia-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span class="text-xs font-black uppercase tracking-widest">{{ $project->end_date?->format('d M, Y') ?? 'NODATE' }}</span>
                        </div>
                    </div>

                    <a href="{{ route('projects.show', $project->id) }}" class="mt-12 block w-full py-6 rounded-[2rem] bg-slate-900 text-white text-center text-[10px] font-black uppercase tracking-[0.5em] shadow-3xl hover:bg-fuchsia-600 transition-all">
                        Execute Mission Node
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-40 text-center uppercase text-slate-300 font-black tracking-widest italic">No data detected</div>
        @endforelse
    </div>
@endsection
