@extends('layouts.frontend')

@section('title', 'SkyPlanner | Neural Command')

@section('content')
    <!-- SECTION 1: QUANTUM HERO -->
    <section id="hero" class="relative min-h-screen flex items-center px-10 overflow-hidden"
             x-data="{ color: '#e800ff' }" @color-shift.window="color = $event.detail">
        <div class="mx-auto max-w-[1400px] w-full grid lg:grid-cols-2 gap-24 items-center">
            <div class="relative z-10 animate__animated animate__fadeIn">
                <div class="inline-flex items-center gap-4 mb-12 text-hyper-fuchsia">
                    <div class="h-[1px] w-12 bg-current opacity-50"></div>
                    <span class="text-[10px] font-black uppercase tracking-[0.8em]">Architectural Node v3.5</span>
                </div>
                <h1 class="sharp-title text-7xl sm:text-[11rem] italic text-white mb-12 uppercase leading-none">COMMAND <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-white/20 transition-all duration-1000" :style="'text-shadow: 0 0 60px ' + color + '66;'">THE CORE.</span></h1>
                <p class="text-xl text-white/40 font-medium leading-relaxed max-w-xl mb-16 uppercase tracking-widest">High-performance project orchestration engine. Built for elite technical leadership.</p>
                <div class="flex gap-10">
                    <a href="#intelligence" class="px-16 py-8 bg-white text-black rounded-full text-xs font-black uppercase tracking-[0.5em] transition-all hover:scale-110 shadow-[0_0_50px_rgba(255,255,255,0.2)]">Intelligence Hub</a>
                    <a href="{{ route('login') }}" class="px-16 py-8 border border-white/20 text-white rounded-full text-xs font-black uppercase tracking-[0.5em] transition-all hover:bg-white/5">Access Node</a>
                </div>
            </div>
            <div class="relative hidden lg:flex items-center justify-center animate-float">
                <div class="h-96 w-96 rounded-[6rem] architect-glass flex flex-col items-center justify-center relative border border-white/10 shadow-[0_0_100px_rgba(255,255,255,0.05)] overflow-hidden">
                    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-60">
                        <source src="{{ asset('images/menu/logoanimado.mp4') }}" type="video/mp4">
                    </video>
                    <div class="absolute inset-0 bg-gradient-to-br opacity-20 transition-all duration-1000" :style="'from-' + color + ' to-transparent'"></div>
                    <div class="relative z-10 flex flex-col items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        <span class="text-4xl font-black text-white mt-8 tracking-tighter italic">SUPREME</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: NEURAL INTELLIGENCE -->
    <section id="intelligence" class="py-40 px-10 relative">
        <div class="mx-auto max-w-[1400px]">
            <div class="flex items-center gap-10 mb-24">
                <h2 class="text-6xl font-black italic text-white uppercase tracking-tighter">Neural <span class="text-white/20">Intelligence.</span></h2>
                <div class="h-[1px] flex-1 bg-white/5"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-24">
                @foreach([
                    ['val' => $stats['total_projects'], 'label' => 'Strategic Missions', 'video' => 'matrixconfig.mp4', 'color' => 'white'],
                    ['val' => $stats['total_stories'], 'label' => 'Neural Nodes', 'video' => 'userstories.mp4', 'color' => '#e800ff'],
                    ['val' => $stats['active_sprints'], 'label' => 'Active Cycles', 'video' => 'sprints.mp4', 'color' => '#6a00ff'],
                    ['val' => $stats['total_tasks'], 'label' => 'Tactical Ops', 'video' => 'filestream.mp4', 'color' => '#00ff80']
                ] as $card)
                    <div class="architect-glass rounded-[3rem] p-10 group hover:border-white/20 transition-all duration-700 relative overflow-hidden shadow-2xl">
                        <!-- Background Video for Metrics -->
                        <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:opacity-30 transition-opacity duration-1000 pointer-events-none">
                            <source src="{{ asset('images/menu/' . $card['video']) }}" type="video/mp4">
                        </video>

                        <div class="relative z-10">
                            <span class="text-6xl font-black text-white italic tracking-tighter block mb-4 group-hover:scale-110 transition-transform" style="color: {{ $card['color'] }}">{{ $card['val'] }}</span>
                            <p class="text-[9px] font-black uppercase tracking-[0.4em] text-white/30 group-hover:text-white transition-colors">{{ $card['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid lg:grid-cols-3 gap-10">
                <div class="architect-glass rounded-[4rem] p-12"><h3 class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40 mb-10 text-center">Node Distribution</h3><div class="h-[300px] w-full"><canvas id="scopeRadarChart"></canvas></div></div>
                <div class="architect-glass rounded-[4rem] p-12 flex flex-col items-center"><h3 class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40 mb-10">Sync Integrity</h3><div class="h-[300px] w-full"><canvas id="completionDonut"></canvas></div></div>
                <div class="architect-glass rounded-[4rem] p-12"><h3 class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40 mb-10">Operational Load</h3><div class="h-[300px] w-full"><canvas id="intensityBarChart"></canvas></div></div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: TACTICAL CANVAS -->
    <section id="canvas" class="py-40 px-10 relative overflow-hidden bg-white/[0.01]" x-data="{ activeProj: 'System Scan' }">
        <div class="mx-auto max-w-[1400px] relative z-10">
            <div class="flex flex-col items-center text-center mb-24">
                <h2 class="text-7xl font-black italic text-white uppercase tracking-tighter mb-6">Tactical <span class="text-white/20">Canvas.</span></h2>
                <div class="flex items-center gap-4">
                    <div class="h-1 w-12 bg-fuchsia-500 rounded-full shadow-[0_0_15px_#e800ff]"></div>
                    <p class="text-[10px] font-black uppercase tracking-[0.8em] text-fuchsia-500" x-text="activeProj"></p>
                    <div class="h-1 w-12 bg-fuchsia-500 rounded-full shadow-[0_0_15px_#e800ff]"></div>
                </div>
            </div>
            <div class="architect-glass rounded-[5rem] h-[450px] relative overflow-hidden border-white/5 group shadow-[0_0_100px_rgba(0,0,0,0.8)]">
                <canvas id="neuralNetworkCanvas" class="absolute inset-0 w-full h-full cursor-crosshair" @node-hover.window="activeProj = $event.detail"></canvas>
                <div class="absolute bottom-12 right-12 p-8 architect-glass rounded-3xl border-white/5 pointer-events-none">
                    <p class="text-[8px] font-black text-white/20 uppercase tracking-[0.4em] mb-4">Tactical Status</p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3"><div class="h-2 w-2 rounded-full bg-fuchsia-500 shadow-[0_0_10px_#e800ff]"></div> <span class="text-[9px] font-bold text-white/60">MASTER MISSION NODE</span></div>
                        <div class="flex items-center gap-3"><div class="h-1 w-1 rounded-full bg-white/20"></div> <span class="text-[9px] font-bold text-white/30">DATA PARTICLE</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: STRATEGIC MATRIX -->
    <section id="matrix" class="py-40 px-10">
        <div class="mx-auto max-w-[1400px]">
            <div class="flex items-center gap-10 mb-24">
                <h2 class="text-7xl font-black italic text-white uppercase tracking-tighter">Strategic <span class="text-white/20">Matrix.</span></h2>
                <div class="h-[1px] flex-1 bg-white/5"></div>
            </div>
            <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($projects as $project)
                    <div class="group h-full">
                        <div class="architect-glass rounded-[4rem] p-12 h-full flex flex-col transition-all duration-1000 hover:border-white/20 relative overflow-hidden shadow-2xl">
                            <!-- Background Video -->
                            <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:opacity-30 transition-opacity duration-1000 pointer-events-none">
                                <source src="{{ asset('images/menu/projects.mp4') }}" type="video/mp4">
                            </video>

                            <div class="relative z-10 flex flex-col h-full">
                                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-white/30 mb-10 block italic">{{ $project->status }}</span>
                                <h3 class="text-4xl font-black text-white mb-8 tracking-tighter leading-none group-hover:text-fuchsia-500 transition-colors uppercase">{{ $project->name }}</h3>
                                <p class="text-white/40 text-sm font-medium leading-relaxed line-clamp-3 mb-12">{{ $project->description }}</p>
                                <div class="mt-auto pt-10 border-t border-white/5 flex items-center justify-between">
                                    <div class="flex -space-x-4">
                                        @foreach($project->members->take(5) as $member)
                                            <div class="h-12 w-12 rounded-2xl border-2 border-slate-950 bg-slate-800 flex items-center justify-center overflow-hidden shadow-2xl relative z-10 hover:z-20 transition-all">
                                                @if($member->profile_photo_path)<img src="{{ asset('storage/' . $member->profile_photo_path) }}" class="h-full w-full object-cover">@else<div class="h-full w-full flex items-center justify-center bg-slate-800 text-white font-black text-xs">{{ substr($member->username, 0, 1) }}</div>@endif
                                            </div>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('frontend.project-detail', $project->id) }}" class="h-14 w-14 rounded-3xl bg-white text-black flex items-center justify-center hover:scale-110 transition-all shadow-2xl">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 5: IDENTITY STREAM -->
    <section id="identity" class="py-40 px-10 bg-white/[0.01]">
        <div class="mx-auto max-w-[1400px]">
            <div class="flex items-center gap-10 mb-32">
                <h2 class="text-7xl font-black italic text-white uppercase tracking-tighter text-center">Identity <span class="text-white/20">Stream.</span></h2>
                <div class="h-[1px] flex-1 bg-white/5"></div>
            </div>
            <div class="flex flex-nowrap gap-10 overflow-x-auto pb-20 no-scrollbar cursor-grab active:cursor-grabbing">
                @foreach($milestones as $m)
                    <div class="min-w-[350px] architect-glass rounded-[3.5rem] p-12 relative overflow-hidden transition-all hover:scale-105 border-white/5 hover:border-fuchsia-500/20 shadow-2xl">
                        <!-- Background Video for Releases/Milestones -->
                        <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:opacity-30 transition-opacity duration-1000 pointer-events-none">
                            <source src="{{ asset('images/menu/releases.mp4') }}" type="video/mp4">
                        </video>

                        <div class="relative z-10 h-full flex flex-col">
                            <span class="text-[9px] font-black uppercase text-fuchsia-500 tracking-[0.5em] mb-8 block italic">{{ $m->created_at->format('M Y') }}</span>
                            <h4 class="text-2xl font-black text-white italic mb-4 uppercase tracking-tighter">{{ $m->name }}</h4>
                            <p class="text-white/40 text-[10px] font-black uppercase tracking-widest">{{ $m->project->name }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 6: FINAL SYNC (JOIN THE INTELLIGENCE) -->
    <section class="py-60 px-10 text-center">
        <div class="mx-auto max-w-[1400px]">
            <h2 class="text-8xl sm:text-[12rem] font-black italic text-white tracking-tighter mb-20 leading-none uppercase">Join the <br> <span class="text-white/10">Intelligence.</span></h2>
            <a href="{{ route('login') }}" class="inline-block px-24 py-10 rounded-full border-2 border-white/10 text-xs font-black uppercase tracking-[1em] text-white hover:bg-white hover:text-black transition-all duration-700">Establish Sync</a>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Chart !== 'undefined') {
                new Chart(document.getElementById('scopeRadarChart').getContext('2d'), { type: 'radar', data: { labels: @json($scopeDistribution->pluck('scope')), datasets: [{ data: @json($scopeDistribution->pluck('count')), backgroundColor: 'rgba(232, 0, 255, 0.1)', borderColor: '#e800ff', borderWidth: 2 }] }, options: { responsive: true, maintainAspectRatio: false, scales: { r: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { display: false } } }, plugins: { legend: { display: false } } } });
                new Chart(document.getElementById('completionDonut').getContext('2d'), { type: 'doughnut', data: { labels: @json($completionStats->pluck('status')), datasets: [{ data: @json($completionStats->pluck('count')), backgroundColor: ['#e800ff', '#6a00ff', '#00ff80'], borderWidth: 0 }] }, options: { cutout: '80%', plugins: { legend: { display: false } } } });
                new Chart(document.getElementById('intensityBarChart').getContext('2d'), { type: 'bar', data: { labels: @json($projectIntensity->pluck('name')), datasets: [{ data: @json($projectIntensity->pluck('count')), backgroundColor: 'rgba(255, 255, 255, 0.1)', borderColor: '#ffffff', borderWidth: 1, borderRadius: 15 }] }, options: { responsive: true, maintainAspectRatio: false, scales: { y: { display: false }, x: { grid: { display: false }, ticks: { color: '#888899' } } }, plugins: { legend: { display: false } } } });
            }

            const canvas = document.getElementById('neuralNetworkCanvas');
            const ctx = canvas.getContext('2d');
            const realProjects = @json($projects->map(fn($p) => ['name' => $p->name]));
            let masterNodes = [];
            let backgroundParticles = [];
            let mouse = { x: null, y: null };
            function init() {
                canvas.width = canvas.offsetWidth; canvas.height = canvas.offsetHeight;
                masterNodes = realProjects.map(p => ({ name: p.name, x: Math.random() * (canvas.width - 400) + 200, y: Math.random() * (canvas.height - 400) + 200, vx: (Math.random() - 0.5) * 0.4, vy: (Math.random() - 0.5) * 0.4, radius: 12 }));
                backgroundParticles = [];
                for(let i=0; i<120; i++) backgroundParticles.push({ x: Math.random() * canvas.width, y: Math.random() * canvas.height, vx: (Math.random() - 0.5) * 0.2, vy: (Math.random() - 0.5) * 0.2, size: Math.random() * 2 });
            }
            function draw() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                backgroundParticles.forEach((p, i) => {
                    p.x += p.vx; p.y += p.vy;
                    if(p.x<0 || p.x>canvas.width) p.vx*=-1; if(p.y<0 || p.y>canvas.height) p.vy*=-1;
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.1)'; ctx.beginPath(); ctx.arc(p.x, p.y, p.size, 0, Math.PI*2); ctx.fill();
                    for(let j=i+1; j<backgroundParticles.length; j++) {
                        let p2 = backgroundParticles[j]; let d = Math.hypot(p.x-p2.x, p.y-p2.y);
                        if(d < 100) { ctx.strokeStyle = 'rgba(255, 255, 255, 0.03)'; ctx.lineWidth = 0.5; ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(p2.x, p2.y); ctx.stroke(); }
                    }
                });
                masterNodes.forEach(node => {
                    node.x += node.vx; node.y += node.vy;
                    if(node.x<100 || node.x>canvas.width-100) node.vx*=-1; if(node.y<100 || node.y>canvas.height-100) node.vy*=-1;
                    const dist = Math.hypot(mouse.x - node.x, mouse.y - node.y);
                    const isHover = dist < 40;
                    if(isHover) window.dispatchEvent(new CustomEvent('node-hover', { detail: 'Active Node: ' + node.name }));
                    ctx.strokeStyle = isHover ? '#e800ff' : 'rgba(232, 0, 255, 0.2)'; ctx.lineWidth = 1; ctx.beginPath(); ctx.arc(node.x, node.y, node.radius + 15 + Math.sin(Date.now()/500)*5, 0, Math.PI*2); ctx.stroke();
                    ctx.shadowBlur = isHover ? 30 : 15; ctx.shadowColor = '#e800ff'; ctx.fillStyle = isHover ? '#fff' : '#e800ff'; ctx.beginPath(); ctx.arc(node.x, node.y, node.radius, 0, Math.PI*2); ctx.fill(); ctx.shadowBlur = 0;
                    ctx.fillStyle = isHover ? '#fff' : 'rgba(255, 255, 255, 0.6)'; ctx.font = 'black 12px Space Grotesk'; ctx.textAlign = 'center'; ctx.fillText(node.name.toUpperCase(), node.x, node.y + 45);
                    backgroundParticles.forEach(p => { let d = Math.hypot(node.x-p.x, node.y-p.y); if(d < 150) { ctx.strokeStyle = `rgba(232, 0, 255, ${0.1 * (1 - d/150)})`; ctx.beginPath(); ctx.moveTo(node.x, node.y); ctx.lineTo(p.x, p.y); ctx.stroke(); } });
                });
                requestAnimationFrame(draw);
            }
            canvas.addEventListener('mousemove', (e) => { const rect = canvas.getBoundingClientRect(); mouse.x = e.clientX - rect.left; mouse.y = e.clientY - rect.top; });
            init(); draw(); window.addEventListener('resize', init);
        });
    </script>
@endsection
