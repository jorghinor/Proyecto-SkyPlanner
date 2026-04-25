@extends('layouts.app')

@section('title', 'Group Architecture | SkyPlanner')

@section('content')
    <style>
        .roles-parallax { perspective: 2000px; }
        .card-role-elite {
            position: relative; overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4);
        }
        .dark .card-role-elite { border-color: rgba(255,255,255,0.05); background: #0f172a; }

        .card-role-elite:hover {
            transform: translateY(-10px) rotateX(2deg);
            box-shadow: 0 40px 100px -20px rgba(99, 102, 241, 0.2);
            border-color: var(--indigo-neon);
        }

        .input-elite {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .dark .input-elite { border: 1px solid rgba(255,255,255,0.05) !important; }
        .input-elite:hover {
            transform: translateX(5px) scale(1.01);
            border-color: var(--indigo-neon) !important;
            box-shadow: 0 10px 20px -10px rgba(99, 102, 241, 0.2);
        }

        .permission-node {
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            border: 2px solid rgba(0,0,0,0.02);
        }
        .dark .permission-node { border-color: rgba(255,255,255,0.02); }
        .permission-node:hover {
            transform: scale(1.02) translateX(5px);
            border-color: var(--indigo-neon);
            background: rgba(99, 102, 241, 0.05) !important;
        }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(99, 102, 241, 0.3) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-role-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeIn">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Configure <span class="text-indigo-600">{{ $role->name }}</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Permission Node Mapping System</p>
            </div>
        </div>
        <a href="{{ route('roles.index') }}" class="px-10 py-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-white/5 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-rose-500 transition-all shadow-xl">Abort Sync</a>
    </div>

    <form action="{{ route('roles.update', $role->id) }}" method="POST" class="roles-parallax">
        @csrf @method('PUT')

        <div class="grid gap-12 lg:grid-cols-3">
            <!-- Sidebar: General Attributes (LEFT TO RIGHT GRADIENT) -->
            <div class="card-role-elite rounded-[4rem] p-1 shadow-3xl animate__animated animate__fadeInLeft h-fit"
                 style="background: linear-gradient(90deg, rgba(99, 102, 241, 0.1) 0%, #ffffff 100%);"
                 @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
                <div class="glow-cursor"></div>
                <div class="rounded-[3.9rem] bg-white/95 dark:bg-slate-950 p-12 relative z-10">
                    <h2 class="text-2xl font-black text-slate-900 dark:text-white mb-10 italic uppercase tracking-tighter leading-none">General Identity</h2>
                    <div class="space-y-8">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Display Handle</label>
                            <input type="text" name="name" value="{{ $role->name }}" required
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white border-0 shadow-inner">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">System Core ID</label>
                            <input type="text" name="slug" value="{{ $role->slug }}" readonly
                                   class="w-full rounded-2xl bg-slate-200 dark:bg-white/5 px-6 py-4 text-sm font-bold text-slate-400 dark:text-slate-600 border-0 font-mono shadow-inner cursor-not-allowed">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content: Access Matrix -->
            <div class="lg:col-span-2">
                <div class="card-role-elite rounded-[4rem] p-1 shadow-3xl animate__animated animate__fadeInUp"
                     style="background: linear-gradient(90deg, rgba(217, 70, 239, 0.1) 0%, #ffffff 100%);"
                     @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
                    <div class="glow-cursor"></div>
                    <div class="rounded-[3.9rem] bg-white/95 dark:bg-slate-950 p-12 lg:p-16 relative z-10">
                        <div class="flex items-center justify-between mb-12">
                            <h2 class="text-3xl font-black text-slate-900 dark:text-white italic uppercase tracking-tighter leading-none flex items-center gap-5">
                                <span class="h-4 w-4 rounded-full bg-indigo-500 animate-pulse shadow-[0_0_15px_indigo]"></span>
                                Permission Grid Matrix
                            </h2>
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            @foreach($permissions as $permission)
                                <label class="permission-node relative flex items-center p-8 rounded-[2.5rem] bg-slate-50 dark:bg-white/5 cursor-pointer group">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                           {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}
                                           class="h-7 w-7 rounded-xl border-2 border-slate-300 text-indigo-600 focus:ring-indigo-500 transition-all">
                                    <div class="ml-6">
                                        <p class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tighter leading-none">{{ $permission->name }}</p>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2 font-mono italic">{{ $permission->slug }}</p>
                                    </div>
                                    <div class="absolute inset-0 rounded-[2.5rem] border-2 border-indigo-500/0 group-hover:border-indigo-500/20 pointer-events-none transition-all"></div>
                                </label>
                            @endforeach
                        </div>

                        <div class="mt-16 pt-12 border-t border-slate-100 dark:border-white/10">
                            <button type="submit" class="w-full py-8 rounded-[2.5rem] bg-slate-900 text-white font-black uppercase tracking-[0.5em] shadow-3xl hover:bg-fuchsia-600 active:scale-95 transition-all duration-500">
                                Synchronize Security Architecture
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
