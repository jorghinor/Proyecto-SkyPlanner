@extends('layouts.app')

@section('title', 'Epic: ' . $epic->name)

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ $epic->name }}</h1>
                <span class="rounded-full bg-sky-50 px-3 py-1 text-[10px] font-black text-sky-600 border border-sky-100 uppercase">{{ $epic->status }}</span>
            </div>
            <p class="mt-2 text-sm text-slate-500 font-medium">
                Project: <span class="text-slate-900 font-bold underline decoration-sky-500/30">{{ $epic->project->name }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('epics.edit', $epic) }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 active:scale-95">Edit Epic</a>
            <a href="{{ route('epics.index') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">Back</a>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-8">
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Epic Description</h2>
                <div class="text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-xl italic">{{ $epic->description ?: 'No detailed description.' }}</div>
            </section>

            <!-- Linked User Stories -->
            <section class="glass-panel p-6 bg-white shadow-sm">
                <div class="flex items-center justify-between mb-6 border-b pb-4">
                    <h2 class="text-xl font-bold text-slate-900">Breakdown Structure</h2>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $epic->userStories->count() }} User Stories</span>
                </div>
                <div class="space-y-4">
                    @forelse($epic->userStories as $story)
                        <div class="p-5 rounded-2xl border {{ $story->status == 'Done' ? 'bg-emerald-50 border-emerald-100' : 'bg-white border-slate-100' }} flex items-center justify-between group hover:border-sky-300 transition">
                            <div>
                                <h3 class="font-bold {{ $story->status == 'Done' ? 'text-emerald-800 line-through opacity-60' : 'text-slate-900' }}">{{ $story->title }}</h3>
                                <div class="mt-2 flex gap-3 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                    <span>Sprint: {{ $story->sprint?->title ?? 'Backlog' }}</span>
                                    <span>•</span>
                                    <span>Owner: {{ $story->owner?->first_name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <span class="rounded px-2 py-0.5 text-[9px] font-black border {{ $story->status == 'Done' ? 'bg-emerald-100 border-emerald-200 text-emerald-700' : 'bg-slate-100 border-slate-200 text-slate-500' }} uppercase">{{ $story->status }}</span>
                                <a href="{{ route('user-stories.edit', $story) }}" class="opacity-0 group-hover:opacity-100 text-sky-600 font-bold text-[9px] uppercase transition">Edit Story</a>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-400 italic">No user stories linked to this epic yet.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="space-y-8">
            <div class="glass-panel p-6 bg-slate-900 text-white shadow-xl">
                <h2 class="text-xs font-black uppercase tracking-[0.2em] text-sky-400 mb-6">Epic Pulse</h2>

                <div class="space-y-6">
                    <!-- Progress Circle / Bar -->
                    @php
                        $percent = $stats['total'] > 0 ? round(($stats['completed'] / $stats['total']) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-[10px] font-bold uppercase text-white/40 mb-2">
                            <span>Completion</span>
                            <span>{{ $percent }}%</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-3 overflow-hidden">
                            <div class="bg-sky-500 h-full rounded-full shadow-[0_0_15px_rgba(14,165,233,0.5)] transition-all duration-700" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/5 text-center">
                            <p class="text-[9px] font-black text-white/30 uppercase tracking-widest">Done</p>
                            <p class="text-2xl font-black text-emerald-400 mt-1">{{ $stats['completed'] }}</p>
                        </div>
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/5 text-center">
                            <p class="text-[9px] font-black text-white/30 uppercase tracking-widest">Active</p>
                            <p class="text-2xl font-black text-sky-400 mt-1">{{ $stats['total'] - $stats['completed'] }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-white/50">Total Budget Hours:</span>
                            <span class="font-black text-sky-400">{{ number_format($epic->userStories->sum('estimated_hours'), 1) }}h</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
