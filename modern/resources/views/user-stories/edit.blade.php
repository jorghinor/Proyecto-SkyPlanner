@extends('layouts.app')

@section('title', 'Re-Sync Story Node | SkyPlanner')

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
            box-shadow: 0 40px 80px -20px rgba(217, 70, 239, 0.2);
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

    <div class="max-w-5xl mx-auto form-parallax-container">
        <!-- Header Section -->
        <div class="mb-12 flex items-center justify-between px-4 animate__animated animate__fadeIn">
            <div class="flex items-center gap-6">
                <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </div>
                <div>
                    <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase leading-none">Sync <span class="text-fuchsia-600">Story</span></h1>
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 mt-2">Adjusting requirement node: {{ $userStory->title }}</p>
                </div>
            </div>
            <a href="{{ route('backlog.index') }}" class="px-8 py-4 bg-white/5 border border-white/10 rounded-2xl text-[9px] font-black uppercase tracking-widest text-slate-400 hover:bg-rose-600 hover:text-white transition-all">
                Abort Sync
            </a>
        </div>

        <!-- Form Card Elite -->
        <div class="card-form-elite rounded-[4rem] p-1 animate__animated animate__fadeInUp shadow-3xl"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

            <div class="glow-cursor"></div>
            <div class="rounded-[3.9rem] bg-white/80 dark:bg-slate-950/90 backdrop-blur-xl p-12 lg:p-16 relative z-10">

                <form action="{{ url('/user-stories/' . $userStory->id) }}" method="POST" class="space-y-10">
                    @csrf
                    @method('PUT')

                    <!-- Selection Row -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-fuchsia-500 transition-colors">Project Source</label>
                            <select name="project_id" required class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white appearance-none cursor-pointer shadow-inner">
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $userStory->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-purple-500 transition-colors">Epic Link</label>
                            <select name="epic_id" class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white appearance-none cursor-pointer shadow-inner">
                                <option value="">NO EPIC</option>
                                @foreach($epics as $epic)
                                    <option value="{{ $epic->id }}" {{ $userStory->epic_id == $epic->id ? 'selected' : '' }}>{{ $epic->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-indigo-500 transition-colors">Target Sprint</label>
                            <select name="sprint_id" class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white appearance-none cursor-pointer shadow-inner">
                                <option value="">BACKLOG</option>
                                @foreach($sprints as $sprint)
                                    <option value="{{ $sprint->id }}" {{ $userStory->sprint_id == $sprint->id ? 'selected' : '' }}>{{ $sprint->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Story Identifier</label>
                        <input type="text" name="title" value="{{ old('title', $userStory->title) }}" required
                               class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-lg font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-fuchsia-500/20 shadow-inner uppercase tracking-widest">
                    </div>

                    <!-- Descriptions -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-400 ml-4 group-hover/field:text-indigo-300 transition-colors">Requirement Definition</label>
                            <textarea name="description" rows="4" class="input-elite w-full rounded-[2.5rem] bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-bold text-slate-600 dark:text-slate-300 italic focus:ring-4 focus:ring-indigo-500/20 shadow-inner">{{ old('description', $userStory->description) }}</textarea>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-500 ml-4 group-hover/field:text-emerald-400 transition-colors">Acceptance Criteria</label>
                            <textarea name="acceptance_criteria" rows="4" class="input-elite w-full rounded-[2.5rem] bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-bold text-slate-600 dark:text-slate-300 italic focus:ring-4 focus:ring-emerald-500/20 shadow-inner">{{ old('acceptance_criteria', $userStory->acceptance_criteria) }}</textarea>
                        </div>
                    </div>

                    <!-- Config Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pt-10 border-t border-slate-100 dark:border-white/5">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Priority</label>
                            <select name="priority" required class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white appearance-none cursor-pointer">
                                @foreach($priorities as $priority)
                                    <option value="{{ $priority->name }}" {{ $userStory->priority == $priority->name ? 'selected' : '' }}>{{ $priority->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Initial Status</label>
                            <select name="status" required class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white appearance-none cursor-pointer">
                                <option value="To Do" {{ $userStory->status == 'To Do' ? 'selected' : '' }}>TO DO</option>
                                <option value="In Progress" {{ $userStory->status == 'In Progress' ? 'selected' : '' }}>IN PROGRESS</option>
                                <option value="Done" {{ $userStory->status == 'Done' ? 'selected' : '' }}>DONE</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Load (Hours)</label>
                            <input type="number" name="estimated_hours" value="{{ old('estimated_hours', $userStory->estimated_hours) }}" step="0.5" class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white font-mono">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4">Operator</label>
                            <select name="user_id" class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-6 py-4 text-xs font-black text-slate-900 dark:text-white appearance-none cursor-pointer">
                                <option value="">UNASSIGNED</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $userStory->user_id == $user->id ? 'selected' : '' }}>{{ $user->username }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-10 border-t border-slate-100 dark:border-white/5">
                        <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gradient-to-r from-fuchsia-600 to-indigo-600 text-white rounded-3xl text-[11px] font-black uppercase tracking-[0.4em] shadow-2xl hover:scale-105 active:scale-95 transition-all duration-500">
                            Synchronize Story Node
                        </button>
                        <a href="{{ route('backlog.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-rose-500 transition-colors">
                            Abort Sync
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
