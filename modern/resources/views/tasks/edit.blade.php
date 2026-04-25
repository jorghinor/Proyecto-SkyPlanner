@extends('layouts.app')

@section('title', 'Sync Tactical Task | SkyPlanner')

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
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.6);
        }

        .input-elite {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .dark .input-elite { border: 1px solid rgba(255,255,255,0.05) !important; }

        .input-elite:hover {
            transform: translateX(5px) scale(1.01);
            border-color: var(--indigo-neon) !important;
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
        <!-- Header Section -->
        <div class="mb-12 flex items-center justify-between px-4 animate__animated animate__fadeIn">
            <div class="flex items-center gap-6">
                <div class="h-16 w-16 bg-slate-900 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </div>
                <div>
                    <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase leading-none">Sync <span class="text-indigo-600">Task</span></h1>
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 mt-2">Adjusting tactical node: {{ $task->title }}</p>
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

                <form action="{{ url('/tasks/' . $task->id) }}" method="POST" class="space-y-10">
                    @csrf
                    @method('PUT')

                    <!-- Requirement Selection -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Strategic Node Association</label>
                        <select name="user_story_id" required
                                class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 appearance-none cursor-pointer shadow-inner">
                            @foreach($userStories as $story)
                                <option value="{{ $story->id }}" {{ old('user_story_id', $task->user_story_id) == $story->id ? 'selected' : '' }}>
                                    {{ $story->project?->name }} // {{ $story->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Task Title -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Task Identifier</label>
                        <input type="text" name="title" value="{{ old('title', $task->title) }}" required
                               class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-lg font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-fuchsia-500/20 shadow-inner uppercase tracking-widest">
                    </div>

                    <!-- Description -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-400 ml-4 group-hover/field:text-indigo-300 transition-colors">Operational Briefing</label>
                        <textarea name="description" rows="3" class="input-elite w-full rounded-[2.5rem] bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-bold text-slate-600 dark:text-slate-300 italic focus:ring-4 focus:ring-indigo-500/20 shadow-inner">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <!-- Type & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-500 ml-4 group-hover/field:text-emerald-400 transition-colors">Task Category</label>
                            <select name="type" required
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-emerald-500 appearance-none cursor-pointer shadow-inner">
                                <option value="Dev" {{ (old('type', $task->type) == 'Dev') ? 'selected' : '' }}>DEVELOPMENT</option>
                                <option value="QA" {{ (old('type', $task->type) == 'QA') ? 'selected' : '' }}>QUALITY ASSURANCE</option>
                                <option value="Doc" {{ (old('type', $task->type) == 'Doc') ? 'selected' : '' }}>DOCUMENTATION</option>
                                <option value="Bug" {{ (old('type', $task->type) == 'Bug') ? 'selected' : '' }}>BUG FIX</option>
                                <option value="Other" {{ (old('type', $task->type) == 'Other') ? 'selected' : '' }}>OTHER</option>
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-indigo-400 transition-colors">Lifecycle State</label>
                            <select name="status" required
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 appearance-none cursor-pointer shadow-inner">
                                <option value="To Do" {{ (old('status', $task->status) == 'To Do') ? 'selected' : '' }}>TO DO</option>
                                <option value="In Progress" {{ (old('status', $task->status) == 'In Progress') ? 'selected' : '' }}>IN PROGRESS</option>
                                <option value="Done" {{ (old('status', $task->status) == 'Done') ? 'selected' : '' }}>DONE</option>
                            </select>
                        </div>
                    </div>

                    <!-- Assignee & Hours -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Field Operator</label>
                            <select name="assignee_id"
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 appearance-none cursor-pointer shadow-inner">
                                <option value="">UNASSIGNED</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (old('assignee_id', $task->assignee_id) == $user->id) ? 'selected' : '' }}>{{ $user->username }} ({{ $user->first_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Tactical Load (Hours)</label>
                            <input type="number" name="estimated_hours" value="{{ old('estimated_hours', $task->estimated_hours) }}" step="0.5" min="0"
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white font-mono shadow-inner">
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-10 border-t border-slate-100 dark:border-white/5">
                        <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gradient-to-r from-indigo-600 to-indigo-800 text-white rounded-3xl text-[11px] font-black uppercase tracking-[0.4em] shadow-2xl hover:scale-105 active:scale-95 transition-all duration-500">
                            Synchronize Tactical Node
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
