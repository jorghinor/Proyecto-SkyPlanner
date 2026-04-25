@extends('layouts.app')

@section('title', 'Plan New Release | SkyPlanner')

@section('content')
    <style>
        .form-parallax-container { perspective: 2000px; }
        .card-form-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5);
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.05) 0%, #ffffff 100%);
        }
        .dark .card-form-elite {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.1) 0%, #0f172a 100%);
            border-color: rgba(255,255,255,0.05);
        }

        .card-form-elite:hover {
            transform: rotateX(2deg) rotateY(1deg);
            box-shadow: 0 40px 80px -20px rgba(99, 102, 241, 0.2);
        }

        .input-elite {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .dark .input-elite { border: 1px solid rgba(255,255,255,0.05) !important; }

        .input-elite:hover {
            transform: translateX(5px) scale(1.01);
            border-color: var(--indigo-neon) !important;
            box-shadow: 0 10px 20px -10px rgba(99, 102, 241, 0.3);
        }

        .input-elite:focus {
            transform: translateX(10px) scale(1.02);
            box-shadow: 0 15px 30px -10px rgba(99, 102, 241, 0.4);
        }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(99, 102, 241, 0.15) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-form-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <div class="max-w-4xl mx-auto form-parallax-container">
        <!-- Header Section -->
        <div class="mb-12 flex items-center gap-6 px-4 animate__animated animate__fadeInDown">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase leading-none">Plan <span class="text-indigo-600">Release</span></h1>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 mt-2">Deploying project roadmap node</p>
            </div>
        </div>

        <!-- Form Card Elite -->
        <div class="card-form-elite rounded-[4rem] p-1 animate__animated animate__zoomIn"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

            <div class="glow-cursor"></div>
            <div class="rounded-[3.9rem] bg-white/80 dark:bg-slate-950/90 backdrop-blur-xl p-12 lg:p-16 relative z-10">

                <!-- Formulario de Registro de Release -->
                <!-- Asegúrate de que el controlador ReleasePageController tenga el método store() -->
                @if ($errors->any())
                    <div class="mb-8 p-6 rounded-3xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800">
                        <ul class="list-disc list-inside text-sm text-rose-600 dark:text-rose-400 font-bold">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!--<form action="{{ route('releases.store') }}" method="POST" class="space-y-10" id="release-form">-->
                <form action="{{ url('/releases') }}" method="POST" class="space-y-10">
                    @csrf

                    <!-- Project Selection -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Strategic Project Link</label>
                        <select name="project_id" required
                                class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 appearance-none cursor-pointer shadow-inner">
                            <option value="">SELECT MISSION NODE...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Release Name -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Release Identifier</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="ENTER VERSION OR NAME..." required
                               class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-lg font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 shadow-inner uppercase tracking-widest">
                    </div>

                    <!-- Description -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Deployment Briefing</label>
                        <textarea name="description" rows="4" placeholder="DESCRIBE RELEASE SCOPE..."
                                  class="input-elite w-full rounded-[2.5rem] bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-bold text-slate-600 dark:text-slate-300 italic focus:ring-4 focus:ring-fuchsia-500/20 shadow-inner">{{ old('description') }}</textarea>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Deployment Start</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}"
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 shadow-inner">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Target Horizon</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}"
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 shadow-inner">
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-10 border-t border-slate-100 dark:border-white/5">
                        <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gradient-to-r from-indigo-600 to-indigo-800 text-white rounded-3xl text-[11px] font-black uppercase tracking-[0.4em] shadow-2xl hover:scale-105 active:scale-95 transition-all duration-500">
                            Establish Release Node
                        </button>
                        <a href="{{ route('releases.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-rose-500 transition-colors">
                            Abort Deployment
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
