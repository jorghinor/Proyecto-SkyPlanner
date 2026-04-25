@extends('layouts.app')

@section('title', 'File Stream Core | SkyPlanner')

@section('content')
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-gradient-to-br from-slate-900 to-slate-800 rounded-[1.5rem] shadow-2xl flex items-center justify-center text-white border-b-4 border-fuchsia-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic">File <span class="text-fuchsia-600">Stream</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Global Artifact Repository</p>
            </div>
        </div>
    </div>

    <!-- Search Artifacts -->
    <section class="mb-12 p-1 bg-gradient-to-r from-slate-900 to-slate-800 rounded-[3rem] shadow-2xl animate__animated animate__fadeIn">
        <div class="rounded-[2.9rem] bg-slate-900/95 backdrop-blur-xl p-6">
            <form action="{{ route('file-stream.index') }}" method="GET" class="flex items-end gap-6 text-white">
                <div class="flex-1 space-y-2">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-fuchsia-400 ml-2">Locate Artifact</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search by file name or mission comment..."
                               class="w-full rounded-2xl border-0 bg-white/5 px-6 py-4 text-sm font-bold text-white focus:ring-2 focus:ring-fuchsia-500 transition-all shadow-inner">
                        <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-fuchsia-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Artifacts Grid -->
    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($attachments as $file)
            <div class="card-architect rounded-[3rem] p-1 group overflow-hidden">
                <div class="rounded-[2.8rem] bg-white p-8 h-full flex flex-col relative overflow-hidden">
                    <!-- File Extension Badge -->
                    <div class="absolute -right-4 -top-4 h-24 w-24 bg-slate-50 rounded-full flex items-center justify-center pt-4 pr-4">
                        <span class="text-[10px] font-black uppercase text-slate-300">{{ pathinfo($file->original_name, PATHINFO_EXTENSION) }}</span>
                    </div>

                    <div class="mb-6">
                        <div class="h-16 w-16 rounded-2xl bg-fuchsia-50 flex items-center justify-center text-fuchsia-600 mb-6 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <h3 class="text-lg font-black text-slate-900 truncate tracking-tight" title="{{ $file->original_name }}">{{ $file->original_name }}</h3>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">Project: {{ $file->userStory->project->name }}</p>
                    </div>

                    <p class="text-xs text-slate-500 italic mb-8 line-clamp-2">"{{ $file->comment ?: 'No technical log provided.' }}"</p>

                    <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="h-8 w-8 rounded-lg bg-slate-900 flex items-center justify-center text-white font-black text-[10px]">
                                {{ substr($file->user->username ?? '?', 0, 1) }}
                            </div>
                            <span class="text-[10px] font-bold text-slate-400">{{ $file->created_at->format('d M, Y') }}</span>
                        </div>

                        <a href="{{ route('attachments.download', $file) }}" class="btn-3d h-10 w-10 rounded-xl bg-slate-900 text-fuchsia-500 flex items-center justify-center hover:bg-fuchsia-600 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-xl font-black text-slate-300 uppercase tracking-[0.3em]">No artifact stream detected</p>
            </div>
        @endforelse
    </div>

    <!-- Paginator -->
    <div class="mt-12">
        {{ $attachments->links() }}
    </div>
@endsection
