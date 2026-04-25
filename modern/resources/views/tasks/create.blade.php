@extends('layouts.app')

@section('title', 'Forge Tactical Task | SkyPlanner')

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
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic uppercase leading-none">Forge <span class="text-indigo-600">Task</span></h1>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 mt-2">Breaking down requirements into tactical nodes</p>
            </div>
        </div>

        <!-- Form Card Elite -->
        <div class="card-form-elite rounded-[4rem] p-1 animate__animated animate__zoomIn"
             @mousemove="const b = $el.getBoundingClientRect(); $el.style.setProperty('--x', ($event.clientX - b.left) + 'px'); $el.style.setProperty('--y', ($event.clientY - b.top) + 'px')">

            <div class="glow-cursor"></div>
            <div class="rounded-[3.9rem] bg-white/80 dark:bg-slate-950/90 backdrop-blur-xl p-12 lg:p-16 relative z-10">

                <!--<form action="{{ route('tasks.store') }}" method="POST" class="space-y-10">-->
                    <form action="{{ url('/tasks') }}" method="POST" class="space-y-10">
                    @csrf

                    <!-- Requirement Selection -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-indigo-500 ml-4 group-hover/field:text-indigo-400 transition-colors">Target Requirement (User Story)</label>
                        <select name="user_story_id" required
                                class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-500/20 appearance-none cursor-pointer shadow-inner">
                            <option value="">SELECT PARENT NODE...</option>
                            @foreach($userStories as $story)
                                <option value="{{ $story->id }}" {{ (old('user_story_id') ?? $preselected_story_id) == $story->id ? 'selected' : '' }}>
                                    {{ $story->project?->name }} // {{ $story->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Task Title -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Task Identifier</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="ENTER ACTIONABLE TITLE..." required
                               class="input-elite w-full rounded-3xl bg-slate-100 dark:bg-white/5 px-8 py-6 text-lg font-black text-slate-900 dark:text-white focus:ring-4 focus:ring-fuchsia-500/20 shadow-inner uppercase tracking-widest">
                    </div>

                    <!-- Description -->
                    <div class="space-y-3 group/field">
                        <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-indigo-300 transition-colors">Operational Briefing</label>
                        <textarea name="description" rows="3" placeholder="DESCRIBE TASK PARAMETERS..."
                                  class="input-elite w-full rounded-[2.5rem] bg-slate-100 dark:bg-white/5 px-8 py-6 text-sm font-bold text-slate-600 dark:text-slate-300 italic focus:ring-4 focus:ring-indigo-500/20 shadow-inner">{{ old('description') }}</textarea>
                    </div>

                    <!-- Type & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-500 ml-4 group-hover/field:text-emerald-400 transition-colors">Task Category</label>
                            <select name="type" required
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-emerald-500 appearance-none cursor-pointer shadow-inner">
                                <option value="Dev">DEVELOPMENT</option>
                                <option value="QA">QUALITY ASSURANCE</option>
                                <option value="Doc">DOCUMENTATION</option>
                                <option value="Other">OTHER</option>
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 ml-4 group-hover/field:text-indigo-400 transition-colors">Lifecycle State</label>
                            <select name="status" required
                                    class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-xs font-black text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 appearance-none cursor-pointer shadow-inner">
                                <option value="To Do">TO DO</option>
                                <option value="In Progress">IN PROGRESS</option>
                                <option value="Done">DONE</option>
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
                                    <option value="{{ $user->id }}">{{ $user->username }} ({{ $user->first_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-3 group/field">
                            <label class="block text-[10px] font-black uppercase tracking-[0.4em] text-fuchsia-500 ml-4 group-hover/field:text-fuchsia-400 transition-colors">Tactical Load (Hours)</label>
                            <input type="number" name="estimated_hours" value="{{ old('estimated_hours') }}" step="0.5" min="0" placeholder="0.0"
                                   class="input-elite w-full rounded-2xl bg-slate-100 dark:bg-white/5 px-8 py-5 text-sm font-black text-slate-900 dark:text-white font-mono shadow-inner">
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pt-10 border-t border-slate-100 dark:border-white/5">
                        <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gradient-to-r from-indigo-600 to-indigo-800 text-white rounded-3xl text-[11px] font-black uppercase tracking-[0.4em] shadow-2xl hover:scale-105 active:scale-95 transition-all duration-500">
                            Establish Tactical Node
                        </button>
                        <a href="{{ route('backlog.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-rose-500 transition-colors">
                            Abort Extraction
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
