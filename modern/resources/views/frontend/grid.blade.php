@extends('layouts.frontend')

@section('title', 'SkyPlanner | Neural Grid')

@section('content')
    <section class="relative pt-20 pb-32 px-10 overflow-hidden"
             x-data="{ color: '#e800ff' }"
             @color-shift.window="color = $event.detail">

        <div class="mx-auto max-w-[1400px]">
            <!-- Header Cinematic -->
            <div class="mb-24 animate__animated animate__fadeInDown">
                <div class="inline-flex items-center gap-4 mb-8">
                    <div class="h-[1px] w-12 bg-white/20"></div>
                    <span class="text-[10px] font-black uppercase tracking-[0.8em] text-white/40">Global Intelligence Matrix</span>
                </div>
                <h1 class="sharp-title text-7xl sm:text-9xl text-white italic uppercase tracking-tighter">Neural <br> <span class="text-white/20">Grid System.</span></h1>
            </div>

            <!-- PRIMARY ANALYTICS CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-20">
                @foreach([
                    ['val' => $stats['total_projects'], 'label' => 'Total Missions', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                    ['val' => $stats['total_stories'], 'label' => 'Data Nodes', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
                    ['val' => $stats['active_sprints'], 'label' => 'Live Cycles', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['val' => $stats['total_tasks'], 'label' => 'Tactical Ops', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2']
                ] as $card)
                    <div class="architect-glass rounded-[3.5rem] p-10 group hover:border-white/20 transition-all duration-700">
                        <div class="flex justify-between items-start mb-10">
                            <div class="h-12 w-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white group-hover:bg-white group-hover:text-black transition-all duration-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}" /></svg>
                            </div>
                            <div class="h-2 w-2 rounded-full animate-pulse shadow-[0_0_15px_rgba(255,255,255,0.5)]" :style="'background-color:' + color"></div>
                        </div>
                        <span class="text-6xl font-black text-white italic tracking-tighter block mb-4 group-hover:scale-110 transition-transform">{{ $card['val'] }}</span>
                        <p class="text-[10px] font-black uppercase tracking-[0.4em] text-white/30">{{ $card['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- ADVANCED DATA VISUALIZATION -->
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Scope Distribution -->
                <div class="architect-glass rounded-[4rem] p-16 animate__animated animate__fadeInLeft">
                    <h3 class="text-2xl font-black italic text-white uppercase tracking-widest mb-12 border-l-4 pl-6" :style="'border-color:' + color">Node Distribution by Scope</h3>
                    <div class="h-[400px] w-full">
                        <canvas id="scopeRadarChart"></canvas>
                    </div>
                </div>

                <!-- System Load Matrix -->
                <div class="architect-glass rounded-[4rem] p-16 animate__animated animate__fadeInRight">
                    <h3 class="text-2xl font-black italic text-white uppercase tracking-widest mb-12 border-l-4 pl-6" :style="'border-color:' + color">Operational Status Grid</h3>
                    <div class="space-y-10">
                        @foreach($statusStats as $stat)
                            <div class="group">
                                <div class="flex justify-between items-end mb-4">
                                    <span class="text-[10px] font-black uppercase tracking-[0.5em] text-white/40">{{ $stat->status }}</span>
                                    <span class="text-lg font-black text-white italic">{{ $stat->count }} UNITS</span>
                                </div>
                                <div class="w-full bg-white/5 h-2 rounded-full overflow-hidden">
                                    @php $p = ($stat->count / max($stats['total_stories'], 1)) * 100; @endphp
                                    <div class="h-full shadow-[0_0_20px_var(--accent-current)] transition-all duration-[2000ms] ease-out"
                                         :style="'width: {{ $p }}%; background-color:' + color"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Chart.js Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('scopeRadarChart').getContext('2d');
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: @json($scopeDistribution->pluck('scope')),
                    datasets: [{
                        label: 'Mission Intensity',
                        data: @json($scopeDistribution->pluck('count')),
                        backgroundColor: 'rgba(232, 0, 255, 0.1)',
                        borderColor: '#e800ff',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#e800ff',
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            grid: { color: 'rgba(255,255,255,0.05)' },
                            angleLines: { color: 'rgba(255,255,255,0.05)' },
                            ticks: { display: false },
                            pointLabels: { color: '#888899', font: { size: 10, weight: 'bold' } }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        </div>
    </script>
@endsection
