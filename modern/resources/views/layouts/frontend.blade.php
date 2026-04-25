<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ scrolled: false, activeColor: '#e800ff' }" @scroll.window="scrolled = (window.pageYOffset > 50)">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SkyPlanner | Ultra Architecture')</title>

        <!-- Architect Typography -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:200,300,400,500,600,700,800|outfit:300,400,600,800,900" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            :root {
                --accent-fuchsia: #e800ff;
                --accent-indigo: #6a00ff;
                --accent-emerald: #00ff80;
                --accent-current: var(--accent-fuchsia);
                --deep-space: #050510;
            }

            body {
                background-color: var(--deep-space);
                color: #ffffff;
                font-family: 'Plus Jakarta Sans', sans-serif;
                overflow-x: hidden;
                image-rendering: -webkit-optimize-contrast;
            }

            .liquid-bg {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background:
                    radial-gradient(circle at 20% 30%, rgba(106, 0, 255, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 70%, rgba(232, 0, 255, 0.1) 0%, transparent 50%),
                    linear-gradient(to bottom, #050510, #0a0a1f);
                z-index: -2;
            }

            .nebula-spot {
                position: fixed; width: 70vw; height: 70vw; border-radius: 50%; filter: blur(150px);
                opacity: 0.25; z-index: -1; pointer-events: none; transition: background-color 1.5s ease;
            }

            .architect-glass {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(30px) saturate(200%);
                border: 1px solid rgba(255, 255, 255, 0.15);
                box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.5);
            }

            .sharp-title { letter-spacing: -0.05em; line-height: 0.85; font-weight: 900; font-family: 'Outfit', sans-serif; }

            .flashlight-aura {
                position: fixed; inset: 0;
                background: radial-gradient(800px circle at var(--x) var(--y), rgba(255,255,255,0.06), transparent 40%);
                z-index: 999; pointer-events: none;
            }

            .reveal-section { opacity: 0; transform: translateY(40px); transition: all 1s cubic-bezier(0.23, 1, 0.32, 1); }
        </style>
    </head>
    <body x-init="window.addEventListener('mousemove', (e) => { document.body.style.setProperty('--x', e.clientX + 'px'); document.body.style.setProperty('--y', e.clientY + 'px'); });">

        <div class="flashlight-aura"></div>
        <div class="liquid-bg"></div>
        <div id="nebula-1" class="nebula-spot animate__animated animate__pulse animate__infinite animate__slower" :style="'background-color: ' + activeColor + '; top: -10%; right: -10%; transform: scale(1.2);'"></div>

        <!-- HEADER -->
        <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-700 px-8 py-6" :class="scrolled ? 'py-3' : 'py-8'">
            <nav class="mx-auto max-w-[1400px] flex items-center justify-between px-10 py-5 architect-glass rounded-[2.5rem]">
                <div class="flex items-center gap-6 group cursor-pointer" onclick="window.location.href='/'">
                    <div class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center transition-all duration-700 group-hover:rotate-[360deg] shadow-[0_0_40px_rgba(255,255,255,0.5)]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <span class="text-2xl font-black tracking-tighter text-white uppercase">SKY<span :style="'color: ' + activeColor" class="transition-colors duration-1000">PLANNER</span></span>
                </div>

                <!-- NAVIGATION NODES - ONE PAGE SCROLL -->
                <div class="hidden lg:flex items-center gap-16">
                    <a href="#matrix" class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40 hover:text-white transition-all">Strategic.Core</a>
                    <a href="#grid" class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40 hover:text-white transition-all">Neural.Grid</a>
                    <a href="#" class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40 hover:text-white transition-all">Data.Stream</a>
                </div>

                <div class="flex items-center gap-8">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-10 py-4 bg-white text-black rounded-full text-[10px] font-black uppercase tracking-widest shadow-[0_0_30px_rgba(255,255,255,0.3)] hover:scale-105 transition-all">Control Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="px-10 py-4 border border-white/20 rounded-full text-[10px] font-black uppercase tracking-widest text-white hover:bg-white hover:text-black transition-all">Establish Link</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main>@yield('content')</main>

        <footer class="mt-60 pb-20 px-10 border-t border-white/10 pt-32 bg-gradient-to-b from-transparent to-white/[0.02]">
            <div class="mx-auto max-w-[1400px] flex flex-col md:flex-row justify-between items-center gap-20">
                <div class="max-w-md text-center md:text-left">
                    <h3 class="text-3xl font-black italic mb-8 uppercase tracking-tighter">SKYPLANNER <span :style="'color: ' + activeColor" class="text-sm tracking-[0.6em] block mt-2 not-italic transition-colors duration-1000">ELITE DIVISION</span></h3>
                    <p class="text-white/40 text-[10px] font-bold uppercase tracking-widest leading-relaxed">Orchestrating high-load architectural systems with surgical precision.</p>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-[10px] font-black text-white/20 uppercase tracking-[1em] mb-4">Supreme Engineering</p>
                    <p class="text-xs font-bold text-white/40">&copy; 2026 ARCHITECTURAL SUPREMACY • ALL DATA ENCRYPTED</p>
                </div>
            </div>
        </footer>

        <!-- SCRIPTS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
        <script>
            gsap.registerPlugin(ScrollTrigger);

            ScrollTrigger.create({
                trigger: "body", start: "top top", end: "bottom bottom",
                onUpdate: (self) => {
                    const p = self.progress;
                    const color = p < 0.33 ? '#e800ff' : (p < 0.66 ? '#6a00ff' : '#00ff80');
                    document.documentElement.style.setProperty('--accent-current', color);
                    window.dispatchEvent(new CustomEvent('color-shift', { detail: color }));
                }
            });

            gsap.utils.toArray('.reveal-section').forEach(section => {
                gsap.from(section, { scrollTrigger: { trigger: section, start: "top 85%" }, y: 80, opacity: 0, duration: 1.8, ease: "power4.out" });
            });

            // Smooth Scroll Logic
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
                });
            });
        </script>
    </body>
</html>
