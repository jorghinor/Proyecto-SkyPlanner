@extends('layouts.app')

@section('title', 'Dashboard Pro | SkyPlanner')

@section('content')
    <style>
        .dashboard-parallax {
            perspective: 2000px;
        }

        .card-metric {
            position: relative;
            overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .card-metric:hover {
            transform: translateY(-15px) rotateX(10deg) rotateY(5deg);
            box-shadow: 0 40px 80px -15px rgba(0, 0, 0, 0.6);
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* Metrics Gradients: Right to Left */
        .grad-projects { background: linear-gradient(270deg, #6366f1 0%, #d946ef 100%); }
        .grad-stories { background: linear-gradient(270deg, #3b82f6 0%, #6366f1 100%); }
        .grad-tasks { background: linear-gradient(270deg, #065f46 0%, #10b981 100%); }
        .grad-cycles { background: linear-gradient(270deg, #d97706 0%, #f59e0b 100%); }

        /* PROJECT CARDS: Vibrant Gradients Left to Right */
        .project-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.15) 0%, #ffffff 100%); }
        .project-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, #ffffff 100%); }
        .project-grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, #ffffff 100%); }

        .dark .project-grad-1 { background: linear-gradient(90deg, rgba(217, 70, 239, 0.2) 0%, #0f172a 100%); }
        .dark .project-grad-2 { background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, #0f172a 100%); }
        .dark .project-grad-3 { background: linear-gradient(90deg, rgba(16, 185, 129, 0.2) 0%, #0f172a 100%); }

        .card-project-pro {
            position: relative;
            overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        .dark .card-project-pro { border-color: rgba(255,255,255,0.05); }
        .card-project-pro:hover {
            transform: translateY(-12px) rotateX(2deg);
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.2);
            border-color: var(--fuchsia-neon);
        }

        /* SPRINT CARDS: Vibrant Gradients Right to Left */
        .sprint-grad-1 { background: linear-gradient(270deg, rgba(217, 70, 239, 0.25) 0%, #ffffff 100%); }
        .sprint-grad-2 { background: linear-gradient(270deg, rgba(99, 102, 241, 0.25) 0%, #ffffff 100%); }
        .sprint-grad-3 { background: linear-gradient(270deg, rgba(16, 185, 129, 0.25) 0%, #ffffff 100%); }
        .sprint-grad-4 { background: linear-gradient(270deg, rgba(245, 158, 11, 0.25) 0%, #ffffff 100%); }

        .dark .sprint-grad-1 { background: linear-gradient(270deg, rgba(217, 70, 239, 0.3) 0%, #0f172a 100%); }
        .dark .sprint-grad-2 { background: linear-gradient(270deg, rgba(99, 102, 241, 0.3) 0%, #0f172a 100%); }
        .dark .sprint-grad-3 { background: linear-gradient(270deg, rgba(16, 185, 129, 0.3) 0%, #0f172a 100%); }
        .dark .sprint-grad-4 { background: linear-gradient(270deg, rgba(245, 158, 11, 0.3) 0%, #0f172a 100%); }

        .card-sprint-pro {
            position: relative;
            overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1);
        }
        .dark .card-sprint-pro { border-color: rgba(255,255,255,0.05); }
        .card-sprint-pro:hover {
            transform: scale(1.02) translateX(15px) rotateY(-5deg);
            box-shadow: 0 35px 70px -20px rgba(0, 0, 0, 0.3);
            border-color: var(--fuchsia-neon);
        }

        .metric-icon-bg {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glow-overlay {
            position: absolute;
            inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(255,255,255,0.4) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s;
            pointer-events: none;
        }
        .card-metric:hover .glow-overlay, .card-sprint-pro:hover .glow-overlay, .card-project-pro:hover .glow-overlay {
            opacity: 1;
        }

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

    <!-- HERO CAROUSEL -->
    <section class="relative mb-16 overflow-hidden rounded-[4rem] bg-slate-950 text-white shadow-[0_40px_80px_-15px_rgba(0,0,0,0.5)] animate__animated animate__fadeIn h-[500px]">
        <div class="swiper mainHeroSwiper h-full w-full">
            <div class="swiper-wrapper">
                @php
                    $slides = [
                        ['title' => 'Mission Control', 'subtitle' => 'Strategic Overview', 'img' => 'projects.mp4', 'desc' => 'Welcome back, ' . auth()->user()->first_name . '. All architectural nodes are synchronized.'],
                        ['title' => 'Operational Requirements', 'subtitle' => 'User Story Stream', 'img' => 'userstories.mp4', 'desc' => 'Managing ' . $stats['stories'] . ' high-priority requirements.'],
                        ['title' => 'Brand Identity', 'subtitle' => 'SkyPlanner Modern', 'img' => 'logoanimado.mp4', 'desc' => 'Evolution of the planning core. Synchronizing ' . $stats['projects'] . ' missions.'],
                    ];
                @endphp
                @foreach($slides as $slide)
                    <div class="swiper-slide relative h-full w-full group">
                        @if(Str::endsWith($slide['img'], '.mp4'))
                            <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover transition-transform duration-[10000ms] scale-100 group-hover:scale-110 opacity-60">
                                <source src="{{ asset('images/menu/' . $slide['img']) }}" type="video/mp4">
                            </video>
                        @else
                            <div class="absolute inset-0 bg-slate-900 bg-cover bg-center transition-transform duration-[10000ms] scale-100 group-hover:scale-110" style="background-image: url('{{ asset('images/menu/' . $slide['img']) }}');"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/80 to-transparent"></div>
                        <div class="relative z-10 flex h-full items-center px-16">
                            <div class="max-w-3xl">
                                <p class="inline-flex items-center gap-3 rounded-full bg-white/5 border border-white/10 px-6 py-2 text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 mb-8 backdrop-blur-md">
                                    <span class="h-2 w-2 rounded-full bg-fuchsia-500 animate-ping"></span>
                                    {{ $slide['title'] }}
                                </p>
                                <h1 class="text-6xl font-black tracking-tighter sm:text-7xl mb-6 leading-none italic">{{ $slide['subtitle'] }}</h1>
                                <p class="text-xl leading-relaxed text-slate-300 font-medium max-w-xl">{{ $slide['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination !bottom-10 !left-16 !text-left !w-auto"></div>
        </div>
    </section>

    <!-- METRICS GRID -->
    <div class="mb-24 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 dashboard-parallax">
        @php
            $metricCards = [
                ['label' => 'Total Projects', 'value' => $stats['projects'], 'class' => 'grad-projects', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z', 'delay' => '0s'],
                ['label' => 'Neural Stories', 'value' => $stats['stories'], 'class' => 'grad-stories', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'delay' => '0.1s'],
                ['label' => 'Tactical Tasks', 'value' => $stats['tasks'], 'class' => 'grad-tasks', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'delay' => '0.2s'],
                ['label' => 'Operational Cycles', 'value' => $stats['releases'], 'class' => 'grad-cycles', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 012-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'delay' => '0.3s'],
            ];
        @endphp
        @foreach($metricCards as $m)
            <div class="card-metric {{ $m['class'] }} rounded-[4rem] p-12 animate__animated animate__fadeInUp group shadow-2xl"
                 style="animation-delay: {{ $m['delay'] }}"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
                <div class="glow-overlay"></div>
                <div class="relative z-10 text-white">
                    <div class="flex items-center justify-between mb-12">
                        <div class="h-16 w-16 rounded-2xl metric-icon-bg flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $m['icon'] }}" /></svg>
                        </div>
                        <span class="text-6xl font-black italic tracking-tighter drop-shadow-2xl">{{ $m['value'] }}</span>
                    </div>
                    <p class="text-[11px] font-black uppercase tracking-[0.5em] opacity-60 group-hover:opacity-100 transition-opacity">{{ $m['label'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- MAIN CONTENT GRID -->
    <div class="grid gap-16 lg:grid-cols-3">
        <!-- PROJECTS SECTION (LEFT TO RIGHT GRADIENTS) -->
        <section class="lg:col-span-2 space-y-12">
            <div class="flex items-center justify-between px-6">
                <h2 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Active <span class="text-fuchsia-600">Projects</span></h2>
                <a href="{{ url('/projects') }}" class="text-[11px] font-black uppercase tracking-[0.4em] text-fuchsia-500 hover:text-indigo-600 transition-colors">Explorer Hub</a>
            </div>

            <div class="grid gap-10 sm:grid-cols-2 dashboard-parallax">
                @foreach($projects as $index => $project)
                    @php $pGrad = 'project-grad-' . (($index % 3) + 1); @endphp
                    <a href="{{ route('projects.show', $project->id) }}"
                       class="card-project-pro {{ $pGrad }} group relative rounded-[4rem] p-10 block animate__animated animate__fadeInLeft shadow-2xl"
                       style="animation-delay: {{ $index * 0.15 }}s"
                       @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
                        <div class="glow-overlay"></div>
                        <div class="absolute left-0 top-0 bottom-0 w-2 bg-gradient-to-b from-fuchsia-500 to-indigo-600 rounded-l-full"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-8">
                                <h3 class="text-3xl font-black text-slate-900 dark:text-white group-hover:text-fuchsia-600 transition-colors leading-tight italic">{{ $project->name }}</h3>
                                <span class="rounded-2xl bg-slate-900 px-4 py-1.5 text-[9px] font-black uppercase text-white shadow-lg">{{ $project->status }}</span>
                            </div>
                            <p class="text-base text-slate-500 leading-relaxed font-medium italic line-clamp-2">"{{ $project->description }}"</p>
                            <div class="mt-12 flex items-center justify-between border-t border-slate-100 dark:border-white/5 pt-8">
                                <div class="flex -space-x-3">
                                    @foreach($project->members->take(3) as $member)
                                        <div class="relative group/agent"
                                             x-data="{ showTooltip: false, x: 0, y: 0 }"
                                             @mouseenter="showTooltip = true; const rect = $el.getBoundingClientRect(); x = rect.left + (rect.width/2); y = rect.top;"
                                             @mouseleave="showTooltip = false">

                                            <div class="h-12 w-12 rounded-2xl border-4 border-white dark:border-slate-900 bg-slate-800 flex items-center justify-center text-[10px] font-black text-white overflow-hidden shadow-xl hover:z-50 transition-all">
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
                                <div class="text-right">
                                    <p class="text-[9px] font-black text-slate-300 uppercase mb-1">Nodes</p>
                                    <p class="text-2xl font-black text-slate-900 dark:text-white italic font-mono">{{ $project->user_stories_count }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- SPRINT SIDEBAR (RIGHT TO LEFT GRADIENTS) -->
        <aside class="space-y-12">
            <h2 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic px-6 uppercase">Sprint <span class="text-indigo-600">Stream</span></h2>
            <div class="space-y-8 dashboard-parallax">
                @foreach($recentSprints as $index => $sprint)
                    @php $sGrad = 'sprint-grad-' . (($index % 4) + 1); @endphp
                    <a href="{{ url('/sprints/' . $sprint->id) }}"
                       class="card-sprint-pro {{ $sGrad }} flex items-center gap-8 p-8 rounded-[3.5rem] group block animate__animated animate__fadeInRight shadow-2xl"
                       style="animation-delay: {{ $index * 0.1 }}s"
                       @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
                        <div class="glow-overlay"></div>
                        <div class="h-20 w-20 rounded-[2rem] bg-slate-950 flex flex-col items-center justify-center text-white shrink-0 group-hover:bg-fuchsia-600 transition-all duration-500 shadow-3xl relative z-10">
                            <span class="text-[11px] font-black uppercase leading-none opacity-40 mb-1">{{ $sprint->start_date?->format('M') }}</span>
                            <span class="text-3xl font-black leading-none italic">{{ $sprint->start_date?->format('d') }}</span>
                        </div>
                        <div class="flex-1 overflow-hidden relative z-10">
                            <h4 class="font-black text-xl text-slate-900 dark:text-white truncate leading-tight group-hover:text-fuchsia-600 transition-colors italic">{{ $sprint->title }}</h4>
                            <p class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mt-2">{{ $sprint->release->project->name }}</p>
                        </div>
                        <div class="h-3 w-3 rounded-full {{ $sprint->status == 'Active' ? 'bg-fuchsia-500 animate-pulse shadow-[0_0_15px_fuchsia]' : 'bg-slate-400' }} relative z-10"></div>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                new Swiper('.mainHeroSwiper', {
                    loop: true,
                    autoplay: { delay: 8000, disableOnInteraction: false },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                        renderBullet: function (index, className) {
                            return '<span class="' + className + ' !bg-white !h-1 !w-8 !rounded-full !opacity-30 hover:!opacity-100 transition-all"></span>';
                        },
                    },
                    effect: 'fade',
                    fadeEffect: { crossFade: true },
                });
            }
        });
    </script>
@endsection
