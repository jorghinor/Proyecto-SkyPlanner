@extends('layouts.app')

@section('title', $release->name)

@section('content')
    <section class="glass-panel p-6">
        <p class="text-xs uppercase tracking-[0.18em] text-slate-500">{{ $release->project?->name }}</p>
        <h1 class="mt-2 text-4xl font-bold">{{ $release->name }}</h1>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $release->description }}</p>
        <p class="mt-4 text-sm text-slate-500">{{ optional($release->start_date)->format('Y-m-d') }} - {{ optional($release->end_date)->format('Y-m-d') }}</p>
    </section>

    <section class="mt-6 glass-panel p-6">
        <h2 class="text-2xl font-semibold">Sprints</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            @foreach ($release->sprints as $sprint)
                <a href="{{ route('sprints.show', $sprint) }}" class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                    <h3 class="font-semibold">{{ $sprint->title }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $sprint->description }}</p>
                    <p class="mt-3 text-xs text-slate-500">Stories: {{ $sprint->userStories->count() }}</p>
                </a>
            @endforeach
        </div>
    </section>
@endsection
