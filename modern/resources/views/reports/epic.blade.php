@extends('layouts.app')

@section('title', 'Epic Analytics | SkyPlanner')

@section('content')
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div class="flex items-center gap-6">
            <div class="h-16 w-16 bg-gradient-to-br from-purple-600 to-fuchsia-600 rounded-[1.5rem] shadow-2xl shadow-purple-200 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic">Epic <span class="text-purple-600">Analytics</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Project: {{ $epic->project->name }} | {{ $epic->name }}</p>
            </div>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('reports.epic.pdf', $epic) }}" class="btn-3d rounded-2xl bg-slate-900 px-8 py-4 text-[11px] font-black text-white uppercase tracking-[0.2em] shadow-xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                Download PDF
            </a>
            <a href="{{ route('epics.index') }}" class="btn-3d rounded-2xl bg-white border-2 border-slate-100 px-8 py-4 text-[11px] font-black text-slate-500 uppercase tracking-[0.2em]">Return</a>
        </div>
    </div>

    <div class="grid gap-10 lg:grid-cols-2">
        <!-- Progress Pie Chart -->
        <div class="card-3d rounded-[4rem] border-2 border-white bg-white p-12 shadow-2xl">
            <h2 class="text-xl font-black text-slate-900 tracking-tight mb-10 flex items-center gap-3">
                <span class="h-2 w-2 rounded-full bg-purple-500"></span>
                Story Completion Status
            </h2>
            <div class="h-[350px] w-full flex justify-center">
                <canvas id="statusPieChart"></canvas>
            </div>
        </div>

        <!-- Epic Performance -->
        <div class="card-3d rounded-[4rem] border-2 border-white bg-slate-900 p-12 shadow-2xl text-white">
            <h2 class="text-xl font-black tracking-tight mb-10 text-purple-400 uppercase tracking-widest flex items-center gap-3">
                <span class="h-2 w-2 rounded-full bg-fuchsia-500 animate-pulse"></span>
                Completion Velocity
            </h2>

            <div class="flex flex-col items-center justify-center py-10">
                <div class="relative h-48 w-48 mb-8">
                    <svg class="h-full w-full" viewBox="0 0 36 36">
                        <path class="text-white/5" stroke-dasharray="100, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3"/>
                        <path class="text-fuchsia-500" stroke-dasharray="{{ $progress }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-5xl font-black italic">{{ $progress }}%</span>
                    </div>
                </div>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400">Epic Mission Complete</p>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="mt-12 card-3d rounded-[4rem] border-2 border-white bg-white p-1 shadow-2xl">
        <div class="rounded-[3.8rem] bg-gradient-to-l from-purple-50/50 via-white to-white p-12">
            <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-8">Integrated Requirements List</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b-2 border-purple-100 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">
                            <th class="py-6 px-4">Identifier / Title</th>
                            <th class="py-6 px-4 text-center">Status</th>
                            <th class="py-6 px-4 text-center">Owner</th>
                            <th class="py-6 px-4 text-right">Estimate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($epic->userStories as $story)
                            <tr class="group hover:bg-purple-50/30 transition-colors">
                                <td class="py-6 px-4">
                                    <div class="font-black text-slate-900 text-lg tracking-tighter">{{ $story->title }}</div>
                                    <div class="text-[9px] font-bold text-purple-400 uppercase tracking-widest">ID: {{ $story->id }}</div>
                                </td>
                                <td class="py-6 px-4 text-center">
                                    <span class="px-4 py-1.5 rounded-full bg-white text-[10px] font-black uppercase text-purple-600 border-2 border-purple-100 shadow-sm">{{ $story->status }}</span>
                                </td>
                                <td class="py-6 px-4 text-center">
                                    <span class="text-xs font-bold text-slate-600 italic">{{ $story->owner?->username ?? 'N/A' }}</span>
                                </td>
                                <td class="py-6 px-4 text-right font-mono font-black text-xl text-slate-900 italic">
                                    {{ number_format($story->estimated_hours, 1) }}h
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
                        backgroundColor: ['#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e'],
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
