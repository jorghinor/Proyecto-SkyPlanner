@extends('layouts.app')

@section('title', 'Release Intelligence | SkyPlanner')

@section('content')
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-gradient-to-br from-indigo-500 to-fuchsia-600 rounded-[1.5rem] shadow-2xl shadow-indigo-200 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic">Release <span class="text-indigo-600">Analytics</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Project: {{ $release->project->name }} | {{ $release->name }}</p>
            </div>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('reports.release.pdf', $release) }}" class="btn-3d rounded-2xl bg-slate-900 px-8 py-4 text-[11px] font-black text-white uppercase tracking-[0.2em] shadow-xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                Download PDF
            </a>
            <a href="{{ route('releases.index') }}" class="btn-3d rounded-2xl bg-white border-2 border-slate-100 px-8 py-4 text-[11px] font-black text-slate-500 uppercase tracking-[0.2em]">Return</a>
        </div>
    </div>

    <div class="grid gap-10 lg:grid-cols-2">
        <!-- Progress Pie Chart -->
        <div class="card-3d rounded-[4rem] border-2 border-white bg-white p-12 shadow-2xl">
            <h2 class="text-xl font-black text-slate-900 tracking-tight mb-10 flex items-center gap-3">
                <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                Story Progression Status
            </h2>
            <div class="h-[350px] w-full flex justify-center">
                <canvas id="statusPieChart"></canvas>
            </div>
        </div>

        <!-- Release Details -->
        <div class="card-3d rounded-[4rem] border-2 border-white bg-slate-900 p-12 shadow-2xl text-white">
            <h2 class="text-xl font-black tracking-tight mb-8 text-indigo-400 uppercase tracking-widest">Temporal Node Data</h2>
            <div class="space-y-6">
                <div class="flex justify-between items-center border-b border-white/10 pb-4">
                    <span class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Start Date</span>
                    <span class="font-black text-xl italic">{{ $release->start_date?->format('d M Y') ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-white/10 pb-4">
                    <span class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Deadline</span>
                    <span class="font-black text-xl italic text-rose-500">{{ $release->end_date?->format('d M Y') ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-white/10 pb-4">
                    <span class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Sprints count</span>
                    <span class="font-black text-xl italic">{{ $release->sprints->count() }} Units</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="mt-12 card-3d rounded-[4rem] border-2 border-white bg-white p-1 shadow-2xl">
        <div class="rounded-[3.8rem] bg-gradient-to-l from-indigo-50/50 via-white to-white p-12">
            <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-8">Comprehensive Sprint Stream</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b-2 border-indigo-100 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">
                            <th class="py-6 px-4">Sprint Mission</th>
                            <th class="py-6 px-4 text-center">Duration</th>
                            <th class="py-6 px-4 text-center">Stories</th>
                            <th class="py-6 px-4 text-right">Estimated Load</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($release->sprints as $sprint)
                            <tr class="group hover:bg-indigo-50/30 transition-colors">
                                <td class="py-6 px-4">
                                    <div class="font-black text-slate-900 text-lg tracking-tighter">{{ $sprint->title }}</div>
                                    <div class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest">ID: {{ $sprint->id }}</div>
                                </td>
                                <td class="py-6 px-4 text-center font-bold text-slate-600 text-xs italic">
                                    {{ $sprint->start_date?->format('d M') }} - {{ $sprint->end_date?->format('d M') }}
                                </td>
                                <td class="py-6 px-4 text-center">
                                    <span class="px-4 py-1.5 rounded-full bg-white text-[10px] font-black uppercase text-indigo-600 border-2 border-indigo-100 shadow-sm">{{ $sprint->userStories->count() }} Stories</span>
                                </td>
                                <td class="py-6 px-4 text-right font-mono font-black text-xl text-slate-900 italic">
                                    {{ number_format($sprint->userStories->sum('estimated_hours'), 1) }}h
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Chart(document.getElementById('statusPieChart'), {
                type: 'pie',
                data: {
                    labels: @json($statusStats->pluck('status')),
                    datasets: [{
                        data: @json($statusStats->pluck('count')),
                        backgroundColor: ['#10b981', '#f59e0b', '#d946ef', '#6366f1', '#f43f5e'],
                        borderWidth: 4, borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { font: { weight: 'bold' } } } }
                }
            });
        });
    </script>
@endsection
