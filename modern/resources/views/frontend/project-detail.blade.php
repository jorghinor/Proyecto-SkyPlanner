@extends('layouts.frontend')

@section('title', 'Mission Profile | ' . $project->name)

@section('content')
    <!-- PROJECT HERO CINEMATIC -->
    <section class="relative pt-20 pb-32 px-10 overflow-hidden"
             x-data="{ color: '#e800ff' }"
             @color-shift.window="color = $event.detail">

        <div class="mx-auto max-w-[1400px]">
            <div class="grid lg:grid-cols-[1fr_450px] gap-20 items-center">

                <div class="animate__animated animate__fadeInLeft">
                    <div class="inline-flex items-center gap-4 mb-10">
                        <div class="h-[1px] w-12 bg-white/20"></div>
                        <span class="text-[10px] font-black uppercase tracking-[0.8em] text-white/40">Active Mission Node</span>
                    </div>

                    <h1 class="sharp-title text-7xl sm:text-9xl text-white mb-10 leading-none">
                        {{ $project->name }}<span :style="'color: ' + color">.</span>
                    </h1>

                    <p class="text-2xl text-white/60 font-light leading-relaxed max-w-2xl mb-16 italic">
                        "{{ $project->description }}"
                    </p>

                    <div class="flex flex-wrap gap-6">
                        <div class="architect-glass rounded-3xl px-10 py-6 border-l-4" :style="'border-color: ' + color">
                            <p class="text-[9px] font-black uppercase tracking-widest text-white/30 mb-2">Operational Status</p>
                            <span class="text-xl font-black text-white uppercase italic tracking-tighter">{{ $project->status }}</span>
                        </div>
                        <div class="architect-glass rounded-3xl px-10 py-6">
                            <p class="text-[9px] font-black uppercase tracking-widest text-white/30 mb-2">Requirement Count</p>
                            <span class="text-xl font-black text-white italic font-mono">{{ $project->userStories->count() }} NODES</span>
                        </div>
                    </div>
                </div>

                <!-- Mission Core Statistics 3D -->
                <div class="relative animate__animated animate__zoomIn">
                    <div class="architect-glass rounded-[5rem] p-12 relative overflow-hidden border-white/10 shadow-[0_0_80px_rgba(0,0,0,0.5)]">
                        <div class="absolute inset-0 bg-gradient-to-br opacity-10" :style="'from-' + color + ' to-transparent'"></div>

                        <h3 class="text-xs font-black uppercase tracking-[0.5em] text-white/40 mb-12 text-center">Neural Synchronization</h3>

                        <!-- Circular Progress Architect Style -->
                        <div class="relative h-64 w-64 mx-auto mb-12">
                            <svg class="h-full w-full -rotate-90" viewBox="0 0 36 36">
                                <circle cx="18" cy="18" r="16" fill="none" class="text-white/5" stroke="currentColor" stroke-width="2"></circle>
                                @php $prog = 75; @endphp
                                <circle cx="18" cy="18" r="16" fill="none" :style="'stroke: ' + color" stroke-width="2" stroke-dasharray="{{ $prog }}, 100" stroke-linecap="round" class="transition-all duration-[2000ms] ease-out shadow-2xl"></circle>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-6xl font-black text-white italic tracking-tighter">{{ $prog }}%</span>
                                <span class="text-[8px] font-black text-white/20 uppercase mt-2">Mission Integrity</span>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black uppercase tracking-widest text-white/40 italic">Releases Deployed</span>
                                <span class="text-lg font-black text-white italic font-mono">{{ $project->releases->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black uppercase tracking-widest text-white/40 italic">Data Artifacts</span>
                                <span class="text-lg font-black text-white italic font-mono">{{ $project->userStories->sum(fn($s) => $s->attachments->count()) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MISSION OPERATORS (TEAM) -->
    <section class="py-40 px-10 reveal-section">
        <div class="mx-auto max-w-[1400px]">
            <div class="flex items-center gap-10 mb-24">
                <h2 class="text-5xl font-black italic text-white uppercase tracking-tighter">Mission <span class="text-white/20">Operators</span></h2>
                <div class="h-[1px] flex-1 bg-white/5"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-10">
                <!-- Project Manager Card -->
                @if($project->manager)
                    <div class="group relative">
                        <div class="architect-glass rounded-[3rem] p-8 text-center transition-all duration-500 hover:border-hyper-fuchsia/50 group-hover:-translate-y-4">
                            <div class="relative h-24 w-24 mx-auto mb-6">
                                <div class="absolute inset-0 bg-hyper-fuchsia blur-2xl opacity-0 group-hover:opacity-30 transition-opacity"></div>
                                <div class="h-24 w-24 rounded-3xl bg-slate-900 border-2 border-white/10 flex items-center justify-center text-3xl font-black text-white relative z-10 overflow-hidden">
                                    @if($project->manager->profile_photo_path)
                                        <img src="{{ Storage::url($project->manager->profile_photo_path) }}" class="h-full w-full object-cover">
                                    @else
                                        {{ substr($project->manager->first_name, 0, 1) }}
                                    @endif
                                </div>
                            </div>
                            <h4 class="text-sm font-black text-white uppercase tracking-widest truncate">{{ $project->manager->username }}</h4>
                            <p class="text-[8px] font-black text-hyper-fuchsia uppercase tracking-[0.3em] mt-2">Lead Architect</p>
                        </div>
                    </div>
                @endif

                @foreach($project->members as $member)
                    @if($project->manager && $member->id === $project->manager->id) @continue @endif
                    <div class="group relative">
                        <div class="architect-glass rounded-[3rem] p-8 text-center transition-all duration-500 hover:border-white/20 group-hover:-translate-y-2">
                            <div class="h-20 w-20 rounded-3xl bg-white/5 border border-white/5 mx-auto mb-6 flex items-center justify-center text-xl font-black text-white/40 overflow-hidden group-hover:text-white transition-colors">
                                @if($member->profile_photo_path)
                                    <img src="{{ Storage::url($member->profile_photo_path) }}" class="h-full w-full object-cover opacity-60 group-hover:opacity-100 transition-opacity">
                                @else
                                    {{ substr($member->first_name, 0, 1) }}
                                @endif
                            </div>
                            <h4 class="text-xs font-bold text-white/60 uppercase tracking-widest truncate group-hover:text-white transition-colors">{{ $member->username }}</h4>
                            <p class="text-[8px] font-black text-white/20 uppercase tracking-[0.3em] mt-2 group-hover:text-white/40 transition-colors">Field Agent</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- STRATEGIC ROADMAP (TIMELINE) -->
    <section class="py-40 px-10 reveal-section bg-white/[0.01]">
        <div class="mx-auto max-w-[1400px]">
            <h2 class="text-7xl font-black italic text-white uppercase tracking-tighter mb-32 text-center">STRATEGIC <span class="text-white/10">ROADMAP</span></h2>

            <div class="space-y-24">
                @foreach($project->releases as $release)
                    <div class="relative pl-24 group">
                        <!-- Vertical Axis Line -->
                        <div class="absolute left-8 top-0 bottom-[-96px] w-[1px] bg-gradient-to-b from-white/20 via-white/5 to-transparent"></div>
                        <!-- Node Pulse -->
                        <div class="absolute left-4 top-4 h-8 w-8 rounded-full bg-slate-900 border-2 border-white/10 flex items-center justify-center shadow-2xl group-hover:scale-125 transition-transform duration-700">
                            <div class="h-2 w-2 rounded-full bg-hyper-fuchsia animate-pulse"></div>
                        </div>

                        <div class="grid lg:grid-cols-[400px_1fr] gap-16 items-start">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-[0.5em] text-hyper-fuchsia mb-4 block italic">{{ $release->start_date?->format('M Y') }}</span>
                                <h3 class="text-5xl font-black text-white tracking-tighter uppercase mb-6">{{ $release->name }}</h3>
                                <p class="text-white/40 text-sm font-medium leading-relaxed uppercase tracking-[0.2em] italic mb-8">"{{ $release->description }}"</p>
                                <div class="inline-flex items-center gap-3 px-6 py-2 rounded-2xl bg-white/5 border border-white/10 text-[9px] font-black text-white/60 uppercase tracking-widest">
                                    {{ $release->sprints->count() }} Operations Integrated
                                </div>
                            </div>

                            <div class="grid gap-8 sm:grid-cols-2">
                                @foreach($release->sprints as $sprint)
                                    <div class="architect-glass rounded-[3rem] p-10 border-white/5 hover:border-white/20 transition-all group/sprint relative overflow-hidden">
                                        <div class="absolute right-0 top-0 p-6 opacity-10 group-hover/sprint:opacity-30 transition-opacity">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                        </div>
                                        <h4 class="text-2xl font-black text-white italic tracking-tighter mb-4">{{ $sprint->title }}</h4>
                                        <p class="text-[9px] font-black uppercase text-white/30 tracking-widest mb-8">{{ $sprint->status }} • {{ $sprint->userStories->count() }} Data Points</p>

                                        <div class="flex justify-between items-center text-[8px] font-black uppercase text-white/20 tracking-[0.3em]">
                                            <span>Start: {{ $sprint->start_date?->format('d M') }}</span>
                                            <span class="text-white/40 italic">Node Completed: {{ $sprint->userStories->where('status', 'Done')->count() }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION: MISSION ESTABLISHED -->
    <section class="py-60 px-10 reveal-section">
        <div class="mx-auto max-w-[1400px] text-center">
            <h2 class="text-6xl font-black italic text-white mb-12 uppercase tracking-tighter">ACCESS FULL <span class="text-hyper-fuchsia">NODE DATA</span></h2>
            <p class="text-white/30 text-xl font-medium mb-20 max-w-2xl mx-auto uppercase tracking-widest leading-relaxed">Login to command the full spectrum of project metrics and manage live tactical execution.</p>
            <a href="{{ route('login') }}" class="btn-pro px-20 py-10 text-white rounded-full text-xs font-black uppercase tracking-[0.6em] transition-all hover:scale-110">Initialize Connection</a>
        </div>
    </section>
@endsection
