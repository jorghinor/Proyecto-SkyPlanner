@extends('layouts.app')

@section('title', 'Initiate Mission Node | SkyPlanner')

@section('content')
    <style>
        .form-parallax-container { perspective: 2000px; }
        .card-form-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5);
            background: linear-gradient(90deg, rgba(217, 70, 239, 0.05) 0%, #ffffff 100%);
        }
        .dark .card-form-elite {
            background: linear-gradient(90deg, rgba(217, 70, 239, 0.1) 0%, #0f172a 100%);
            border-color: rgba(255,255,255,0.05);
        }

        .card-form-elite:hover {
            transform: rotateX(2deg) rotateY(1deg);
            box-shadow: 0 40px 80px -20px rgba(217, 70, 239, 0.3);
        }

        .input-elite {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .dark .input-elite { border: 1px solid rgba(255,255,255,0.05) !important; }

        .input-elite:hover {
            transform: translateX(5px) scale(1.01);
            border-color: var(--fuchsia-neon) !important;
            box-shadow: 0 10px 20px -10px rgba(217, 70, 239, 0.3);
        }

        .input-elite:focus {
            transform: translateX(10px) scale(1.02);
            box-shadow: 0 15px 30px -10px rgba(217, 70, 239, 0.4);
        }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(217, 70, 239, 0.15) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-form-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <div class="max-w-4xl mx-auto form-parallax-container">
        <!-- Header -->
        <div class="mb-12 flex items-center gap-6 px-4 animate__animated animate__fadeInDown">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase leading-none">Initiate <span class="text-fuchsia-600">Mission</span></h1>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 mt-2">Establishing new operational project node</p>
            </div>
        </div>

        <!-- Form Card Elite -->
        <div class="card-form-elite rounded-[4rem] p-1 animate__animated animate__zoomIn shadow-3xl"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

            <div class="glow-cursor"></div>
            <div class="rounded-[3.9rem] bg-white/80 dark:bg-slate-950/90 backdrop-blur-xl p-12 lg:p-16 relative z-10">

                <form action="{{ url('/projects') }}" method="POST" class="space-y-10">
                    @csrf

                    <!-- Project Name -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Mission Identifier</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="ENTER MISSION NAME..." required
                               class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-lg font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-fuchsia-500/20 shadow-inner uppercase tracking-widest">
                        @error('name') <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest mt-2 ml-4 animate-pulse">!! {{ $message }}</p> @enderror
                    </div>

                    <!-- Description -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-400 ml-4 group-hover/field:text-indigo-300 transition-colors">Operational Briefing</label>
                        <textarea name="description" rows="4" placeholder="DESCRIBE MISSION OBJECTIVES..."
                                  class="input-elite w-full rounded-[2.5rem] bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-bold text-slate-600 dark:text-slate-300 italic focus:ring-4 focus:ring-indigo-500/20 shadow-inner">{{ old('description') }}</textarea>
                    </div>

                    <!-- Dates Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Deployment Date</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" required
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-fuchsia-500 shadow-inner">
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Extraction Date</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" required
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-fuchsia-500 shadow-inner">
                        </div>
                    </div>

                    <!-- Config Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-500 ml-4 group-hover/field:text-emerald-400 transition-colors">Mission Status</label>
                            <select name="status" required
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-emerald-500 appearance-none cursor-pointer shadow-inner">
                                <option value="Active">ACTIVE OPERATION</option>
                                <option value="Inactive">STAND BY</option>
                                <option value="Completed">MISSION COMPLETE</option>
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Lead Architect</label>
                            <select name="manager_id"
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-fuchsia-500 appearance-none cursor-pointer shadow-inner">
                                <option value="{{ auth()->id() }}">CURRENT: {{ auth()->user()->username }}</option>
                                @foreach($users as $user)
                                    @if($user->id != auth()->id())
                                        <option value="{{ $user->id }}">{{ $user->username }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-10 border-t border-slate-100 dark:border-white/5">
                        <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gradient-to-r from-fuchsia-600 to-indigo-600 text-white rounded-3xl text-[11px] font-black uppercase tracking-[0.4em] shadow-2xl hover:scale-110 active:scale-95 transition-all duration-500">
                            Establish Mission Node
                        </button>
                        <a href="{{ route('projects.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-rose-500 transition-colors">
                            Abort Initialization
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
