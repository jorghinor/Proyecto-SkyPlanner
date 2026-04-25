@extends('layouts.app')

@section('title', 'Sprint Intelligence | SkyPlanner')

@section('content')
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-gradient-to-br from-fuchsia-500 to-rose-600 rounded-[1.5rem] shadow-2xl shadow-fuchsia-200 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic">Sprint <span class="text-fuchsia-600">Analytics</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Project: {{ $sprint->release->project->name }}</p>
            </div>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('reports.sprint.pdf', $sprint) }}" class="btn-3d rounded-2xl bg-slate-900 px-8 py-4 text-[11px] font-black text-white uppercase tracking-[0.2em] shadow-xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                Download PDF
            </a>
            <a href="{{ route('sprints.index') }}" class="btn-3d rounded-2xl bg-white border-2 border-slate-100 px-8 py-4 text-[11px] font-black text-slate-500 uppercase tracking-[0.2em]">Return</a>
        </div>
    </div>

    <div class="grid gap-10 lg:grid-cols-2">
        <!-- Scope Pie Chart -->
        <div class="card-3d rounded-[4rem] border-2 border-white bg-white p-12 shadow-2xl">
            <h2 class="text-xl font-black text-slate-900 tracking-tight mb-10 flex items-center gap-3">
                <span class="h-2 w-2 rounded-full bg-fuchsia-500"></span>
                Story Scope Distribution
            </h2>
            <div class="h-[350px] w-full flex justify-center">
                <canvas id="scopePieChart"></canvas>
            </div>
        </div>

        <!-- Status Bar Chart -->
        <div class="card-3d rounded-[4rem] border-2 border-white bg-slate-900 p-12 shadow-2xl text-white">
            <h2 class="text-xl font-black tracking-tight mb-10 flex items-center gap-3 text-fuchsia-400">
                <span class="h-2 w-2 rounded-full bg-fuchsia-500 animate-pulse"></span>
                Lifecycle Progression
            </h2>
            <div class="h-[350px] w-full">
                <canvas id="statusBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="mt-12 card-3d rounded-[4rem] border-2 border-white bg-white p-1 shadow-2xl">
        <div class="rounded-[3.8rem] bg-gradient-to-l from-fuchsia-50/50 via-white to-white p-12">
            <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-8">Tactical Data Stream</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b-2 border-fuchsia-100 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">
                            <th class="py-6 px-4">Identifier</th>
                            <th class="py-6 px-4 text-center">Priority</th>
                            <th class="py-6 px-4 text-center">Status</th>
                            <th class="py-6 px-4 text-right">Cycle Load</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($sprint->userStories as $story)
                            <tr class="group hover:bg-fuchsia-50/30 transition-colors">
                                <td class="py-6 px-4 font-black text-slate-900 text-lg tracking-tighter">{{ $story->title }}</td>
                                <td class="py-6 px-4 text-center">
                                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-[10px] font-black uppercase text-slate-500 border border-slate-200">{{ $story->priority ?? 'MEDIUM' }}</span>
                                </td>
                                <td class="py-6 px-4 text-center">
                                    <span class="px-4 py-1.5 rounded-full bg-white text-[10px] font-black uppercase text-fuchsia-600 border-2 border-fuchsia-100 shadow-sm">{{ $story->status }}</span>
                                </td>
                                <td class="py-6 px-4 text-right font-mono font-black text-xl text-slate-900 italic">{{ number_format($story->estimated_hours, 1) }}h</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { font: { weight: 'bold', family: 'Space Grotesk' } } } }
            };

            new Chart(document.getElementById('scopePieChart'), {
                type: 'pie',
                data: {
                    labels: @json($scopeStats->pluck('scope')),
                    datasets: [{
                        data: @json($scopeStats->pluck('count')),
                        backgroundColor: ['#d946ef', '#c026d3', '#86198f', '#701a75', '#4a044e'],
                        borderWidth: 4, borderColor: '#fff'
                    }]
                },
                options: commonOptions
            });

            new Chart(document.getElementById('statusBarChart'), {
                type: 'bar',
                data: {
                    labels: @json($statusStats->pluck('status')),
                    datasets: [{
                        label: 'Nodes',
                        data: @json($statusStats->pluck('count')),
                        backgroundColor: '#d946ef',
                        borderRadius: 15
                    }]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } },
                        x: { grid: { display: false }, ticks: { color: '#64748b' } }
                    }
                }
            });
        });
    </script>
@endsection
