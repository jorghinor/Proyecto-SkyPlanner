@extends('layouts.frontend')

@section('title', 'SkyPlanner | Strategic Portfolio')

@section('content')
    <!-- PORTFOLIO HERO -->
    <section class="relative pt-20 pb-32 px-10 overflow-hidden" x-data="{ color: '#e800ff' }" @color-shift.window="color = $event.detail">
        <div class="mx-auto max-w-[1400px]">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-12 mb-24 animate__animated animate__fadeIn">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-4 mb-8 text-hyper-fuchsia">
                        <div class="h-[1px] w-12 bg-current opacity-50"></div>
                        <span class="text-[10px] font-black uppercase tracking-[0.8em]">Operational Stream</span>
                    </div>
                    <h1 class="sharp-title text-7xl sm:text-[10rem] text-white italic leading-none uppercase">Strategic <br> <span class="text-white/10">Portfolio.</span></h1>
                </div>

                <div class="w-full lg:w-[400px]">
                    <form action="{{ route('frontend.portfolio') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="SEARCH MISSIONS..."
                               class="w-full bg-white/5 border border-white/10 rounded-full px-10 py-7 text-xs font-black uppercase tracking-widest text-white focus:ring-2 transition-all outline-none"
                               :style="'focus-ring-color: ' + color">
                        <button type="submit" class="absolute right-8 top-1/2 -translate-y-1/2 text-white/40 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- PROJECTS ARCHITECTURE GRID -->
            <div class="grid gap-16 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($projects as $project)
                    <div class="group h-full animate__animated animate__fadeInUp">
                        <div class="architect-glass rounded-[5rem] p-16 h-full flex flex-col transition-all duration-1000 hover:border-white/20 relative overflow-hidden">

                            <div class="flex justify-between items-start mb-16">
                                <span class="px-6 py-2 rounded-2xl bg-white/5 text-[10px] font-black uppercase tracking-widest text-white/40 border border-white/10 group-hover:text-white transition-colors">{{ $project->status }}</span>
                                <div class="h-3 w-3 rounded-full shadow-[0_0_20px_var(--accent-current)]" :style="'background-color: ' + color"></div>
                            </div>

                            <h3 class="text-5xl font-black text-white mb-10 tracking-tighter leading-none group-hover:italic transition-all duration-500 uppercase">{{ $project->name }}</h3>
                            <p class="text-white/30 text-base font-medium leading-relaxed uppercase tracking-widest line-clamp-3 mb-16">{{ $project->description ?: 'Mission BRIEFING PENDING.' }}</p>

                            <!-- PURE OPERATOR STREAM -->
                            <div class="mt-auto pt-12 border-t border-white/5 flex flex-col gap-6">
                                <!-- Manager as text, not photo -->
                                @if($project->manager)
                                    <p class="text-[8px] font-black text-white/20 uppercase tracking-[0.4em] italic">
                                        Lead Architect: <span class="text-white/60 not-italic">{{ $project->manager->username }}</span>
                                    </p>
                                @endif

                                <div class="flex items-center justify-between">
                                    <div class="flex -space-x-4">
                                        @foreach($project->members->take(5) as $member)
                                            <div class="h-14 w-14 rounded-2xl border-2 border-slate-950 bg-slate-900 flex items-center justify-center overflow-hidden shadow-2xl relative z-10 hover:z-20 hover:-translate-y-2 transition-all group/agent">
                                                @if($member->profile_photo_path)
                                                    <img src="{{ asset('storage/' . $member->profile_photo_path) }}" class="h-full w-full object-cover">
                                                @else
                                                    <div class="h-full w-full flex items-center justify-center bg-slate-800 text-white font-black text-sm uppercase">
                                                        {{ substr($member->username ?? $member->first_name, 0, 1) }}
                                                    </div>
                                                @endif

                                                <!-- Identity Overlay -->
                                                <div class="absolute inset-0 bg-black/90 opacity-0 group-hover/agent:opacity-100 transition-opacity flex flex-col items-center justify-center p-2 text-center">
                                                    <span class="text-[8px] font-black uppercase text-white leading-tight">{{ $member->username }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <a href="{{ route('frontend.project-detail', $project->id) }}"
                                       class="h-16 w-16 rounded-[2rem] bg-white text-black flex items-center justify-center hover:scale-110 transition-all shadow-[0_0_40px_rgba(255,255,255,0.2)] group/btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 transition-transform duration-500 group-hover:btn:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-60 text-center">
                        <p class="text-2xl font-black text-white/10 uppercase tracking-[1em] italic">No active data streams detected</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-32 flex justify-center text-white font-black">
                {{ $projects->links() }}
            </div>
        </div>
    </section>
@endsection
