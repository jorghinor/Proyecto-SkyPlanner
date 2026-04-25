<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
        mobileMenuOpen: false,
        isDarkMode: localStorage.getItem('obsidianMode') === 'true'
      }"
      x-init="$watch('isDarkMode', val => localStorage.setItem('obsidianMode', val))"
      :class="{ 'dark': isDarkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SkyPlanner Modern')</title>

        <!-- Typography & Styles -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700|inter:400,600,800" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            :root { --fuchsia-neon: #d946ef; --indigo-neon: #6366f1; --slate-900: #0f172a; }
            [x-cloak] { display: none !important; }
            .dark body { background-color: #020617; color: #f1f5f9; }
            .dark .glass-panel { background: rgba(15, 23, 42, 0.85); border-color: rgba(255, 255, 255, 0.1); }
            body { background-color: #f8fafc; transition: all 0.5s ease; }
            .nav-tabs-container { display: flex; background: rgba(15, 23, 42, 0.04); padding: 5px; border-radius: 1.5rem; gap: 4px; }
            .nav-tab-item { padding: 10px 18px; border-radius: 1.2rem; font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #64748b; }
            .nav-tab-item.active { background: var(--slate-900); color: white; }
            .dark .nav-tab-item.active { background: var(--fuchsia-neon); }
            .theme-toggle-btn { width: 56px; height: 28px; background: #0f172a; border-radius: 20px; cursor: pointer; position: relative; border: 1px solid rgba(255,255,255,0.1); }
            .toggle-indicator { position: absolute; top: 3px; left: 3px; width: 22px; height: 22px; background: white; border-radius: 50%; transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); display: flex; align-items: center; justify-content: center; }
            .dark .toggle-indicator { transform: translateX(28px); background: #0f172a; }
            .menu-node { position: relative; overflow: hidden; transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1); border: 1px solid rgba(255,255,255,0.1); background: black; }
            .menu-node:hover { transform: scale(1.05); border-color: var(--fuchsia-neon); }
            .node-video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.7; }
        </style>
    </head>
    <body class="font-sans selection:bg-fuchsia-100 selection:text-fuchsia-900" @keydown.escape="mobileMenuOpen = false">

        <!-- ALERT SYSTEM (NEON NOTIFICATIONS) -->
        <div class="fixed top-32 right-10 z-[200] flex flex-col gap-4 w-96">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="animate__animated animate__fadeInRight p-1 rounded-3xl bg-gradient-to-r from-emerald-500 to-teal-600 shadow-2xl shadow-emerald-500/20">
                    <div class="bg-slate-900 rounded-[1.4rem] p-6 flex items-center gap-4">
                        <div class="h-10 w-10 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-500"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg></div>
                        <p class="text-xs font-black text-white uppercase tracking-widest">{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" class="animate__animated animate__shakeX p-1 rounded-3xl bg-gradient-to-r from-rose-500 to-fuchsia-600 shadow-2xl shadow-rose-500/20">
                    <div class="bg-slate-900 rounded-[1.4rem] p-6 flex flex-col gap-2">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-xl bg-rose-500/20 flex items-center justify-center text-rose-500"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg></div>
                            <p class="text-xs font-black text-white uppercase tracking-widest italic">Mission Aborted</p>
                        </div>
                        <ul class="text-[10px] text-rose-400 font-bold ml-14 space-y-1">@foreach($errors->all() as $error)<li>> {{ $error }}</li>@endforeach</ul>
                    </div>
                </div>
            @endif
        </div>

        <!-- COMMAND CORE OVERLAY (MOBILE MENU) -->
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-6">
            <div class="absolute inset-0 bg-slate-950/98 backdrop-blur-3xl" @click="mobileMenuOpen = false"></div>
            <button @click="mobileMenuOpen = false" class="absolute top-10 right-10 z-[110] h-16 w-16 rounded-3xl bg-fuchsia-600 text-white flex items-center justify-center shadow-2xl hover:rotate-90 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
            <div class="relative w-full max-w-6xl bg-white/5 border border-white/10 rounded-[4rem] p-10 shadow-[0_0_100px_rgba(217,70,239,0.1)] overflow-y-auto max-h-[92vh]">
                <div class="flex flex-col items-center mb-12 text-center">
                    <div class="h-24 w-24 rounded-[2.5rem] overflow-hidden mb-6 border-2 border-fuchsia-500 shadow-[0_0_30px_rgba(217,70,239,0.3)] mx-auto"><video autoplay loop muted playsinline class="h-full w-full object-cover"><source src="{{ asset('images/menu/logoanimado.mp4') }}" type="video/mp4"></video></div>
                    <h2 class="text-3xl font-black text-white italic tracking-tighter uppercase">Command <span class="text-fuchsia-500">Core</span></h2>
                </div>
                <div class="grid grid-cols-3 gap-6">
                    @php $menuItems = [['label' => 'Projects', 'video' => 'projects.mp4', 'url' => '/projects'], ['label' => 'Epics', 'video' => 'epics.mp4', 'url' => '/epics'], ['label' => 'Releases', 'video' => 'releases.mp4', 'url' => '/releases'], ['label' => 'Sprints', 'video' => 'sprints.mp4', 'url' => '/sprints'], ['label' => 'Backlog', 'video' => 'backlog.mp4', 'url' => '/backlog'], ['label' => 'User Stories', 'video' => 'userstories.mp4', 'url' => '/user-stories'], ['label' => 'Team Sync', 'video' => 'teamsync.mp4', 'url' => '/users'], ['label' => 'Matrix Config', 'video' => 'matrixconfig.mp4', 'url' => '/catalogs'], ['label' => 'Role Arch', 'video' => 'rolearch.mp4', 'url' => '/roles'], ['label' => 'Permissions', 'video' => 'permissions.mp4', 'url' => '/roles'], ['label' => 'File Stream', 'video' => 'filestream.mp4', 'url' => '/file-stream']]; @endphp
                    @foreach($menuItems as $m)
                        <a href="{{ url($m['url']) }}" @click="mobileMenuOpen = false" class="menu-node group aspect-[4/3] rounded-[2.5rem] overflow-hidden bg-black border border-white/10 transition-all hover:border-fuchsia-500"><video autoplay loop muted playsinline class="node-video"><source src="{{ asset('images/menu/' . $m['video']) }}" type="video/mp4"></video><div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/20 to-transparent opacity-90"></div><div class="absolute inset-x-0 bottom-0 p-6 text-center"><span class="text-white font-black text-[10px] uppercase tracking-[0.3em] drop-shadow-lg">{{ $m['label'] }}</span></div></a>
                    @endforeach
                    <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="menu-node w-full aspect-[4/3] rounded-[2.5rem] bg-rose-600/10 border-2 border-rose-500/30 flex flex-col items-center justify-center gap-4 hover:bg-rose-600 group animate__animated animate__zoomIn"><video autoplay loop muted playsinline class="node-video opacity-40 group-hover:opacity-100"><source src="{{ asset('images/menu/terminate.mp4') }}" type="video/mp4"></video><div class="relative z-10 flex flex-col items-center gap-3"><img src="{{ asset('images/menu/back_index.png') }}" class="h-10 w-10 group-hover:rotate-12 transition-transform"><span class="text-rose-500 group-hover:text-white font-black text-[10px] uppercase tracking-[0.3em]">Terminate</span></div></button></form>
                </div>
            </div>
        </div>

        <!-- MAIN HEADER -->
        <div class="fixed top-0 left-0 right-0 z-50 px-4 py-6">
            <header class="mx-auto max-w-[95%] px-8 py-4 glass-panel rounded-[2.5rem] flex items-center justify-between animate__animated animate__fadeInDown">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-4">
                        <div @click="mobileMenuOpen = true" class="h-11 w-11 bg-slate-950 rounded-2xl flex items-center justify-center shadow-xl cursor-pointer hover:scale-110 transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16M4 12h16m-7 6h7" /></svg></div>
                        <a href="{{ url('/') }}" class="text-xl font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden xl:block">SKYPLANNER <span class="text-fuchsia-600 italic">PRO</span></a>
                    </div>
                    <nav class="hidden lg:flex nav-tabs-container">
                        @php $tabs = [['url' => '/dashboard', 'label' => 'Dashboard'], ['url' => '/projects', 'label' => 'Projects'], ['url' => '/epics', 'label' => 'Epics'], ['url' => '/releases', 'label' => 'Releases'], ['url' => '/sprints', 'label' => 'Sprints'], ['url' => '/backlog', 'label' => 'Backlog'], ['url' => '/users', 'label' => 'Users'], ['url' => '/audit-logs', 'label' => 'Audit'], ['url' => '/catalogs', 'label' => 'Settings']]; @endphp
                        @foreach($tabs as $tab)<a href="{{ url($tab['url']) }}" class="nav-tab-item {{ request()->is(trim($tab['url'], '/') . '*') ? 'active' : '' }}">{{ $tab['label'] }}</a>@endforeach
                    </nav>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ url('/') }}" class="h-10 w-10 rounded-2xl flex items-center justify-center bg-indigo-600 text-white shadow-lg hover:scale-110 transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></a>
                    <div @click="isDarkMode = !isDarkMode" class="theme-toggle-btn"><div class="toggle-indicator"><svg x-show="!isDarkMode" class="h-3.5 w-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 18v1m9-9h-1M3 12H2m3.343-5.657l-.707-.707m12.728 12.728l-.707-.707M6.343 17.657l-.707.707M17.657 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg><svg x-show="isDarkMode" class="h-3.5 w-3.5 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg></div></div>
                    @auth<div class="flex items-center gap-3 bg-slate-100/50 dark:bg-white/5 rounded-2xl px-4 py-2 border border-slate-200 dark:border-white/10 shadow-sm"><p class="text-[10px] font-black text-slate-900 dark:text-white uppercase hidden md:block">{{ auth()->user()->username }}</p><div class="h-8 w-8 rounded-xl bg-gradient-to-br from-fuchsia-500 to-indigo-600 flex items-center justify-center text-white font-black text-[10px] border-2 border-white overflow-hidden shadow-lg">@if(auth()->user()->profile_photo_path)<img src="{{ Storage::url(auth()->user()->profile_photo_path) }}" class="h-full w-full object-cover">@else{{ substr(auth()->user()->first_name, 0, 1) }}@endif</div></div>@endauth
                </div>
            </header>
        </div>

        <!-- GLOBAL HERO BANNER -->
        @auth
            @if(!request()->is('dashboard') && !request()->is('sprint-kanban/*'))
            <div class="mx-auto max-w-[95%] px-4 pt-40">
                <section class="relative overflow-hidden rounded-[4rem] bg-slate-950 text-white shadow-[0_40px_80px_-15px_rgba(0,0,0,0.5)] h-[350px]">
                    <div class="swiper globalHeroSwiper h-full w-full">
                        <div class="swiper-wrapper">
                            @php
                                $slides = [
                                    ['title' => 'Neural Operations', 'img' => 'fondoskyplanner1.jpg', 'desc' => 'System Synchronized. Active missions: ' . $globalStats['projects']],
                                    ['title' => 'Operational Stream', 'img' => 'userstory.jpg', 'desc' => 'Backlog Insight. Total Requirements: ' . $globalStats['stories']],
                                    ['title' => 'Requirement Node', 'img' => 'showuserstory.jpg', 'desc' => 'Ultra-precise specification orchestration engine.']
                                ];
                            @endphp
                            @foreach($slides as $slide)
                                <div class="swiper-slide relative h-full w-full">
                                    <div class="absolute inset-0 bg-slate-900 bg-cover bg-center" style="background-image: url('{{ asset('images/menu/' . $slide['img']) }}');"></div>
                                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/60 to-transparent"></div>
                                    <div class="relative z-10 flex h-full items-center px-16">
                                        <div class="max-w-2xl">
                                            <p class="inline-flex items-center gap-3 rounded-full bg-white/5 border border-white/10 px-6 py-2 text-[9px] font-black uppercase tracking-[0.3em] text-fuchsia-400 mb-6 backdrop-blur-md">
                                                <span class="h-2 w-2 rounded-full bg-fuchsia-500 animate-ping"></span>
                                                {{ $slide['title'] }}
                                            </p>
                                            <h1 class="text-5xl font-black tracking-tighter mb-4 italic uppercase">SkyPlanner Engine</h1>
                                            <p class="text-lg text-slate-300 font-medium">{{ $slide['desc'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination !bottom-8 !left-16 !text-left !w-auto"></div>
                    </div>
                </section>
            </div>
            @else <div class="pt-40"></div> @endif
        @endauth

        <div class="mx-auto min-h-screen max-w-[95%] px-4 pt-12 pb-12 lg:px-8">
            <main>@yield('content')</main>
            <footer class="mt-32 border-t border-slate-200/60 dark:border-white/10 pt-16 pb-12 text-center animate__animated animate__fadeIn"><div class="flex flex-col items-center gap-6"><div class="h-14 w-14 bg-slate-900 rounded-[1.5rem] flex items-center justify-center shadow-2xl border-b-4 border-fuchsia-500"><svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg></div><p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em]">&copy; {{ date('Y') }} SKYPLANNER <span class="text-fuchsia-600 font-black italic">PRO ENGINE</span><span class="mx-4 opacity-20">|</span><span class="bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 px-4 py-1.5 rounded-full shadow-sm text-slate-500 font-mono">NODE v3.2.5-OBSIDIAN</span></p></div></footer>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>document.addEventListener('DOMContentLoaded', function() { if (typeof Swiper !== 'undefined') { const globalHero = document.querySelector('.globalHeroSwiper'); if (globalHero) { new Swiper('.globalHeroSwiper', { loop: true, autoplay: { delay: 5000, disableOnInteraction: false }, pagination: { el: '.swiper-pagination', clickable: true, renderBullet: function (index, className) { return '<span class="' + className + ' !bg-white !h-1 !w-6 !rounded-full !opacity-30 hover:!opacity-100 transition-all"></span>'; }, }, effect: 'fade', fadeEffect: { crossFade: true }, }); } } });</script>
    </body>
</html>
