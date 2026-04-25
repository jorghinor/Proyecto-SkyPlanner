@extends('layouts.app')

@section('title', 'Forensic Audit Log | SkyPlanner')

@section('content')
    <style>
        .audit-parallax { perspective: 2000px; }
        .card-audit-elite {
            position: relative; overflow: hidden;
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }
        .dark .card-audit-elite { background: #0f172a; border-color: rgba(255,255,255,0.05); }

        .card-audit-elite:hover {
            transform: rotateX(2deg);
            box-shadow: 0 40px 80px -20px rgba(99, 102, 241, 0.2);
        }

        .log-row-elite {
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        .log-row-elite:hover {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.05) 0%, transparent 100%);
            transform: translateX(10px);
        }

        .glow-cursor {
            position: absolute; inset: 0;
            background: radial-gradient(800px circle at var(--x, 50%) var(--y, 50%), rgba(99, 102, 241, 0.15) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s; pointer-events: none;
        }
        .card-audit-elite:hover .glow-cursor { opacity: 1; }
    </style>

    <!-- Header Section -->
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 012.293.707V19a2 2 0 01-2 2z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase">Forensic <span class="text-indigo-600">Logs</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Total System Trazability Stream</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar (Neon Shield) -->
    <section class="mb-16 p-1 bg-gradient-to-r from-slate-900 via-indigo-600 to-indigo-900 rounded-[3rem] shadow-2xl animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-8">
            <form action="{{ route('audit-logs.index') }}" method="GET" class="flex flex-wrap items-end gap-8 text-white">
                <div class="flex-1 min-w-[300px] space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 ml-2">Identify Action Pattern</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search identifier or operator..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>
                <div class="w-full sm:w-64 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 ml-2">Operation Node</label>
                    <select name="action" onchange="this.form.submit()"
                            class="w-full rounded-2xl border-0 bg-white/5 px-5 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-indigo-500 appearance-none cursor-pointer">
                        <option value="" class="bg-slate-900">All Operations</option>
                        <option value="created" {{ $selectedAction == 'created' ? 'selected' : '' }} class="bg-slate-900">Created</option>
                        <option value="status_changed" {{ $selectedAction == 'status_changed' ? 'selected' : '' }} class="bg-slate-900">Kanban Move</option>
                        <option value="deleted" {{ $selectedAction == 'deleted' ? 'selected' : '' }} class="bg-slate-900">Deleted</option>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <!-- Logs Stream (The Master Container) -->
    <div class="audit-parallax">
        <div class="card-audit-elite rounded-[4rem] p-1 animate__animated animate__fadeInUp shadow-3xl"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

            <div class="glow-cursor"></div>
            <div class="rounded-[3.8rem] overflow-x-auto p-10 bg-white/95 dark:bg-slate-950 relative z-10">
                <table class="w-full text-left border-separate border-spacing-y-4">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.5em] text-slate-400">
                            <th class="px-6 py-4">Temporal Node</th>
                            <th class="px-6 py-4">Operator</th>
                            <th class="px-6 py-4">Action Identity</th>
                            <th class="px-6 py-4">Mission Details</th>
                            <th class="px-6 py-4 text-right">Secure IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr class="log-row-elite group">
                                <td class="px-6 py-8 bg-slate-50/50 dark:bg-white/[0.02] rounded-l-[2rem] border-y border-l border-slate-100 dark:border-white/5">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-900 dark:text-white font-mono">{{ $log->created_at->format('H:i:s') }}</span>
                                        <span class="text-[9px] font-bold text-slate-400 mt-1 uppercase">{{ $log->created_at->format('d M, Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-8 bg-slate-50/50 dark:bg-white/[0.02] border-y border-slate-100 dark:border-white/5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-xs shadow-lg">
                                            {{ substr($log->user->username ?? '?', 0, 1) }}
                                        </div>
                                        <span class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ $log->user->username ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-8 bg-slate-50/50 dark:bg-white/[0.02] border-y border-slate-100 dark:border-white/5">
                                    <span class="px-4 py-1.5 rounded-xl {{ $log->action == 'status_changed' ? 'bg-fuchsia-500' : 'bg-slate-900' }} text-white text-[8px] font-black uppercase tracking-widest shadow-xl">
                                        {{ str_replace('_', ' ', $log->action) }}
                                    </span>
                                </td>
                                <td class="px-6 py-8 bg-slate-50/50 dark:bg-white/[0.02] border-y border-slate-100 dark:border-white/5">
                                    <p class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-tight">{{ $log->description }}</p>
                                    @if($log->payload)
                                        <span class="text-[8px] font-black text-indigo-500 uppercase tracking-[0.2em] mt-2 block">Structural Change Logged</span>
                                    @endif
                                </td>
                                <td class="px-6 py-8 bg-slate-50/50 dark:bg-white/[0.02] rounded-r-[2rem] border-y border-r border-slate-100 dark:border-white/5 text-right">
                                    <span class="text-[10px] font-black text-slate-400 font-mono tracking-widest bg-white dark:bg-slate-900 px-3 py-1 rounded-lg border border-slate-100 dark:border-white/10 shadow-sm">{{ $log->ip_address }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-40 text-center uppercase text-slate-300 font-black tracking-[1em] italic">No forensic data detected</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Paginator Elite -->
    <div class="mt-12">
        {{ $logs->links() }}
    </div>
@endsection
