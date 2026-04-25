@extends('layouts.app')

@section('title', 'Group Management | SkyPlanner')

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
            box-shadow: 0 40px 100px -20px rgba(99, 102, 241, 0.3);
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

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x, 50%) var(--y, 50%), rgba(99, 102, 241, 0.3) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-role-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <!-- Header Section -->
    <div class="mb-16 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Security <span class="text-indigo-600">Groups</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Access Role Architecture Stream</p>
            </div>
        </div>
    </div>

    <div class="grid gap-12 lg:grid-cols-3 roles-parallax">
        <!-- New Role Form (LEFT TO RIGHT GRADIENT) -->
        <div class="card-role-elite rounded-[4rem] p-1 h-fit shadow-3xl animate__animated animate__fadeInLeft"
             style="background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, #ffffff 100%);"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
            <div class="glow-cursor"></div>
            <div class="rounded-[3.9rem] bg-white/95 dark:bg-slate-950 p-12 relative z-10">
                <h2 class="text-2xl font-black text-slate-900 dark:text-white mb-8 italic uppercase tracking-tighter">Forge New Role</h2>
                <form action="{{ route('roles.store') }}" method="POST" class="space-y-8">
                    @csrf
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Display Identity</label>
                        <input type="text" name="name" placeholder="e.g. Lead Developer" required
                               class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white border-0 shadow-inner uppercase">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">System Slug</label>
                        <input type="text" name="slug" placeholder="e.g. lead-dev" required
                               class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white border-0 font-mono shadow-inner">
                    </div>
                    <button type="submit" class="w-full rounded-2xl bg-indigo-600 py-5 text-[10px] font-black uppercase tracking-widest text-white shadow-2xl hover:bg-indigo-700 active:scale-95 transition-all">
                        Initialize Group Node
                    </button>
                </form>
            </div>
        </div>

        <!-- Roles List (DYNAMIC TILES) -->
        <div class="lg:col-span-2 space-y-8 animate__animated animate__fadeInUp">
            @foreach($roles as $index => $role)
                @php $rGrad = $index % 2 == 0 ? 'rgba(99, 102, 241, 0.1)' : 'rgba(217, 70, 239, 0.1)'; @endphp
                <div class="card-role-elite rounded-[3.5rem] p-1 shadow-2xl group"
                     style="background: linear-gradient(90deg, {{ $rGrad }} 0%, #ffffff 100%);"
                     @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">
                    <div class="glow-cursor"></div>
                    <div class="rounded-[3.4rem] bg-white/95 dark:bg-slate-950 p-10 flex items-center justify-between relative z-10">
                        <div class="flex items-center gap-8">
                            <div class="h-16 w-16 rounded-[1.8rem] bg-slate-900 border-2 border-indigo-500/30 flex items-center justify-center text-indigo-400 font-black text-2xl italic shadow-2xl group-hover:rotate-12 transition-transform">
                                {{ substr($role->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tighter uppercase italic leading-none">{{ $role->name }}</h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em] mt-3 font-mono">{{ $role->slug }} // {{ $role->users_count }} OPERATORS</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <a href="{{ route('roles.edit', $role->id) }}" class="h-14 px-8 rounded-2xl bg-slate-900 text-white flex items-center gap-3 text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
                                Configure Architecture
                            </a>
                            @if($role->slug !== 'admin')
                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('¿De-initialize role architecture?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="h-14 w-14 rounded-2xl bg-white border border-slate-100 text-rose-500 flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
