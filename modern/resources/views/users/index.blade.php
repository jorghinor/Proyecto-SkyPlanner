@extends('layouts.app')

@section('title', 'Team Directory Pro | SkyPlanner')

@section('content')
    <style>
        .users-parallax { perspective: 2000px; }
        .card-user-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4);
        }
        .dark .card-user-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-user-elite:hover {
            transform: translateY(-15px) rotateX(4deg);
            box-shadow: 0 40px 100px -20px rgba(99, 102, 241, 0.3);
            border-color: var(--indigo-neon);
        }

        /* Directional Gradients for Users */
        .user-grad-1 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.1) 0%, #ffffff 100%); }
        .user-grad-2 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.1) 0%, #ffffff 100%); }

        .dark .user-grad-1 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, #0f172a 100%); }
        .dark .user-grad-2 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.2) 0%, #0f172a 100%); }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(99, 102, 241, 0.3) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-user-elite:hover .glow-cursor { opacity: 1; }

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
            box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.6);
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
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Team <span class="text-indigo-600">Sync</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Resource & Personnel Infrastructure</p>
            </div>
        </div>
        <a href="{{ route('users.create') }}" class="px-10 py-5 bg-gradient-to-r from-indigo-600 to-fuchsia-600 rounded-3xl text-[11px] font-black text-white uppercase tracking-widest shadow-2xl hover:scale-105 transition-all">
            + Recruit New Agent
        </a>
    </div>

    <!-- Search Bar -->
    <section class="mb-16 p-1 bg-gradient-to-r from-indigo-500 via-fuchsia-600 to-indigo-500 rounded-[3rem] shadow-2xl animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-6">
            <form action="{{ route('users.index') }}" method="GET" class="flex items-end gap-6 text-white">
                <div class="flex-1 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 ml-2">Identify Field Operator</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search by identifier, name or frequency..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Users Grid -->
    <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-3 users-parallax">
        @forelse($users as $index => $user)
            @php $grad = 'user-grad-' . (($index % 2) + 1); @endphp
            <div class="card-user-elite {{ $grad }} group relative rounded-[4.5rem] p-1 animate__animated animate__fadeInUp shadow-2xl"
                 style="animation-delay: {{ $index * 0.1 }}s"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

                <div class="glow-cursor"></div>
                <div class="rounded-[4.3rem] h-full w-full p-12 relative z-10 overflow-hidden flex flex-col items-center text-center">

                    <!-- Actions Overlay -->
                    <div class="absolute top-10 right-10 flex gap-4 opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0">
                        <a href="{{ route('reports.user.pdf', $user->id) }}" class="h-12 w-12 rounded-xl bg-slate-950 shadow-xl flex items-center justify-center text-indigo-400 hover:scale-110 transition-all" title="Profile Log">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        </a>
                        <a href="{{ route('users.edit', $user->id) }}" class="h-12 w-12 rounded-xl bg-white shadow-xl flex items-center justify-center text-indigo-600 hover:scale-110 transition-all border border-indigo-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                        </a>
                    </div>

                    <!-- PROFILE AVATAR WITH TOOLTIP -->
                    <div class="relative mb-10 mt-4 group/agent"
                         x-data="{ showTooltip: false, x: 0, y: 0 }"
                         @mouseenter="showTooltip = true; const rect = $el.getBoundingClientRect(); x = rect.left + (rect.width/2); y = rect.top;"
                         @mouseleave="showTooltip = false">

                        <div class="absolute inset-0 bg-indigo-500 blur-3xl opacity-0 group-hover:opacity-20 transition-opacity"></div>
                        @if($user->profile_photo_path)
                            <img src="{{ Storage::url($user->profile_photo_path) }}" class="h-36 w-32 rounded-[3.5rem] object-cover ring-[15px] ring-indigo-50/50 dark:ring-white/5 shadow-3xl rotate-3 group-hover:rotate-0 transition-all duration-700 border-4 border-white dark:border-white/10 relative z-10">
                        @else
                            <div class="h-32 w-32 rounded-[3.5rem] bg-slate-900 border-4 border-white dark:border-white/10 shadow-3xl flex items-center justify-center text-5xl font-black text-indigo-500 uppercase relative z-10">
                                {{ substr($user->first_name, 0, 1) }}
                            </div>
                        @endif

                        <!-- Slim Teleported Tooltip Modal -->
                        <template x-teleport="body">
                            <div x-show="showTooltip"
                                 class="user-tooltip"
                                 :class="showTooltip ? 'tooltip-visible' : ''"
                                 :style="`left: ${x}px; top: ${y}px;`"
                                 x-transition:enter="animate__animated animate__zoomIn animate__faster"
                                 x-transition:leave="animate__animated animate__zoomOut animate__faster">
                                <div class="flex flex-col items-center text-center">
                                    <div class="h-14 w-14 rounded-[1rem] border-2 border-fuchsia-500 mb-3 overflow-hidden shadow-2xl">
                                        @if($user->profile_photo_path)<img src="{{ Storage::url($user->profile_photo_path) }}" class="h-full w-full object-cover">@else<div class="h-full w-full flex items-center justify-center bg-white/10 text-fuchsia-500 font-black text-xs">{{ substr($user->first_name, 0, 1) }}</div>@endif
                                    </div>
                                    <h4 class="tooltip-fuchsia text-xs uppercase tracking-widest mb-1">{{ $user->username }}</h4>
                                    <p class="tooltip-fuchsia opacity-80 text-[9px] italic mb-4">{{ $user->email }}</p>
                                    <span class="px-3 py-1 rounded-full bg-fuchsia-600 text-white text-[7px] font-black uppercase tracking-[0.1em] shadow-lg">
                                        {{ $user->is_super_admin ? 'Strategic Architect' : 'System Operator' }}
                                    </span>
                                </div>
                            </div>
                        </template>

                        <div class="absolute -bottom-3 -right-3 h-12 w-12 rounded-2xl {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }} border-4 border-white dark:border-slate-900 shadow-2xl flex items-center justify-center z-20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>

                    <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tighter leading-none group-hover:text-indigo-600 transition-colors uppercase italic">{{ $user->first_name }} {{ $user->last_name }}</h2>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.4em] mt-4">{{ $user->is_super_admin ? 'Strategic Architect' : 'System Operator' }}</p>

                    <div class="mt-12 grid grid-cols-2 gap-8 border-t border-slate-100 dark:border-white/5 pt-10 w-full">
                        <div class="text-center">
                            <p class="text-[9px] font-black text-slate-300 uppercase mb-2">Projects</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white italic font-mono">{{ $user->managed_projects_count ?? 0 }}</p>
                        </div>
                        <div class="text-center border-l border-slate-100 dark:border-white/5">
                            <p class="text-[9px] font-black text-slate-300 uppercase mb-2">Operations</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white italic font-mono">{{ $user->tasks_count }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-40 text-center uppercase text-slate-300 font-black tracking-widest italic">No operational agents found</div>
        @endforelse
    </div>
@endsection
