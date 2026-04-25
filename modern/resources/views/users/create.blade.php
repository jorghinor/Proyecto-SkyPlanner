@extends('layouts.app')

@section('title', 'Recruit New Agent | SkyPlanner')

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
        <div class="mb-12 flex items-center gap-6 px-4 animate__animated animate__fadeIn">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase leading-none">Recruit <span class="text-indigo-600">Agent</span></h1>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 mt-2">Deploying new tactical resource to matrix</p>
            </div>
        </div>

        <!-- Form Card Elite -->
        <div class="card-form-elite rounded-[4rem] p-1 animate__animated animate__zoomIn"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

            <div class="glow-cursor"></div>
            <div class="rounded-[3.9rem] bg-white/80 dark:bg-slate-950/90 backdrop-blur-xl p-12 lg:p-16 relative z-10">

                <form action="{{ route('users.store') }}" method="POST" class="space-y-10">
                    @csrf

                    <!-- Identity Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-indigo-500 transition-colors">First Identity</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                   class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 shadow-inner uppercase">
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-indigo-500 transition-colors">Last Identity</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                   class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 shadow-inner uppercase">
                        </div>
                    </div>

                    <!-- Credential Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Agent Handle (Username)</label>
                            <input type="text" name="username" value="{{ old('username') }}" required
                                   class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white font-mono focus:ring-4 focus:ring-indigo-500/20 shadow-inner uppercase">
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Digital Frequency (Email)</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 shadow-inner">
                        </div>
                    </div>

                    <!-- Security Row -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Initial Access Cipher (Password)</label>
                        <input type="password" name="password" required
                               class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-fuchsia-500/20 shadow-inner">
                    </div>

                    <!-- Configuration Toggles -->
                    <div class="flex flex-wrap gap-10 pt-6 border-t border-slate-100 dark:border-white/5">
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <input type="checkbox" name="is_active" value="1" checked
                                   class="h-6 w-6 rounded-xl border-2 border-slate-300 text-indigo-600 focus:ring-indigo-500 transition-all">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover/toggle:text-indigo-500 transition-colors">Node Active</span>
                        </label>
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <input type="checkbox" name="is_super_admin" value="1"
                                   class="h-6 w-6 rounded-xl border-2 border-slate-300 text-fuchsia-600 focus:ring-fuchsia-500 transition-all">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover/toggle:text-fuchsia-500 transition-colors">Master Architect Privileges</span>
                        </label>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-10 border-t border-slate-100 dark:border-white/5">
                        <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gradient-to-r from-indigo-600 to-indigo-800 text-white rounded-3xl text-[11px] font-black uppercase tracking-[0.4em] shadow-2xl hover:scale-105 active:scale-95 transition-all duration-500">
                            Deploy Agent to Matrix
                        </button>
                        <a href="{{ route('users.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-rose-500 transition-colors">
                            Abort Recruitment
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
