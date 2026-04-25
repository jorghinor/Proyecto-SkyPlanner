@extends('layouts.app')

@section('title', 'Project: ' . $project->name)

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ $project->name }}</h1>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-black text-emerald-600 border border-emerald-100 uppercase">{{ $project->status }}</span>
            </div>
            <p class="mt-2 text-sm text-slate-500 font-medium">
                Manager: <span class="text-slate-900 font-bold">{{ $project->manager?->first_name ?? 'Not assigned' }}</span>
                <span class="mx-3 text-slate-300">|</span>
                Start Date: <span class="text-slate-700 font-bold">{{ $project->start_date?->format('M d, Y') ?? 'N/A' }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.edit', $project) }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 active:scale-95">Edit Project</a>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-3">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-8">
            <section class="glass-panel p-6 bg-white shadow-sm">
                <h2 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4">Description</h2>
                <div class="text-slate-700 leading-relaxed">{{ $project->description ?: 'No project description.' }}</div>
            </section>

            <!-- RELEASES & SPRINTS -->
            <section class="glass-panel p-6 bg-white shadow-sm">
                <div class="flex items-center justify-between mb-6 border-b pb-4">
                    <h2 class="text-xl font-bold text-slate-900">Planned Releases</h2>
                    <a href="{{ route('releases.create', ['project_id' => $project->id]) }}" class="text-sky-600 text-xs font-black uppercase tracking-widest hover:underline">+ New Release</a>
                </div>
                <div class="space-y-4">
                    @foreach($project->releases as $release)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <h3 class="font-bold text-slate-900">{{ $release->name }}</h3>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($release->sprints as $sprint)
                                    <a href="{{ route('sprints.show', $sprint) }}" class="rounded-lg bg-white border border-slate-200 px-3 py-1 text-[10px] font-bold text-slate-600 hover:border-sky-500 transition">
                                        {{ $sprint->title }} ({{ $sprint->status }})
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Sidebar: TEAM MEMBERS (Punto 1) -->
        <aside class="space-y-8">
            <section class="glass-panel p-6 bg-slate-900 text-white shadow-xl">
                <h2 class="text-sm font-black uppercase tracking-widest text-sky-400 mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    Project Team
                </h2>

                <!-- Miembros actuales -->
                <div class="space-y-3 mb-8">
                    @forelse($project->members as $member)
                        <div class="flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                @if($member->profile_photo_path)
                                    <img src="{{ Storage::url($member->profile_photo_path) }}" class="h-8 w-8 rounded-full object-cover ring-2 ring-white/10">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-white/10 flex items-center justify-center text-[10px] font-bold uppercase">{{ substr($member->first_name, 0, 1) }}</div>
                                @endif
                                <span class="text-xs font-bold text-white/80">{{ $member->first_name }} {{ $member->last_name }}</span>
                            </div>
                            <form action="{{ route('projects.members.remove', [$project, $member]) }}" method="POST" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 text-[10px] font-black uppercase">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-white/30 italic">No members assigned yet.</p>
                    @endforelse
                </div>

                <!-- Agregar miembro -->
                <div class="border-t border-white/10 pt-6">
                    <form action="{{ route('projects.members.add', $project) }}" method="POST" class="space-y-3">
                        @csrf
                        <select name="user_id" required class="w-full rounded-xl bg-white/10 border-white/20 text-white text-xs px-4 py-3 focus:ring-sky-500">
                            <option value="">Select User to Add</option>
                            @foreach($allUsers as $user)
                                <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full rounded-xl bg-sky-600 py-3 text-[10px] font-black uppercase tracking-widest hover:bg-sky-500 shadow-lg shadow-sky-900/50 transition">
                            Add Member
                        </button>
                    </form>
                </div>
            </section>
        </aside>
    </div>
@endsection
