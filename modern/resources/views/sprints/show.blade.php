@extends('layouts.app')

@section('title', 'Sprint Architecture | ' . $sprint->title)

@section('content')
    <style>
        .kanban-board-parallax {
            perspective: 1000px;
        }

        .kanban-column-architect {
            border: 2px solid rgba(15, 23, 42, 0.1);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.2);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
        }

        .column-todo {
            background: linear-gradient(180deg, rgba(241, 245, 249, 0.9) 0%, rgba(203, 213, 225, 0.5) 100%);
            border-top: 8px solid #64748b;
        }

        .column-inprogress {
            background: linear-gradient(180deg, rgba(253, 244, 255, 0.95) 0%, rgba(217, 70, 239, 0.15) 100%);
            border-top: 8px solid #d946ef;
            box-shadow: 0 40px 80px -20px rgba(217, 70, 239, 0.2);
        }

        .column-done {
            background: linear-gradient(180deg, rgba(236, 253, 245, 0.95) 0%, rgba(16, 185, 129, 0.15) 100%);
            border-top: 8px solid #10b981;
            box-shadow: 0 40px 80px -20px rgba(16, 185, 129, 0.2);
        }

        .parallax-floating-node {
            position: absolute;
            z-index: -1;
            filter: blur(80px);
            opacity: 0.4;
            pointer-events: none;
            transition: transform 0.3s ease-out;
        }

        .kanban-card-drag {
            transform: rotate(4deg) scale(1.08);
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.5) !important;
            cursor: grabbing !important;
        }

        .kanban-ghost {
            opacity: 0.15;
            background: #d946ef !important;
            border: 3px dashed #d946ef !important;
        }

        .stats-banner-architect {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 30px 70px -20px rgba(0,0,0,0.4);
        }
    </style>

    <!-- Kanban Header -->
    <div class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between px-4 animate__animated animate__fadeInDown">
        <div>
            <div class="flex items-center gap-5">
                <div class="h-16 w-16 bg-slate-950 rounded-[1.8rem] flex items-center justify-center shadow-3xl border-b-4 border-fuchsia-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <div>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic uppercase">Sprint <span class="text-fuchsia-600">Core</span></h1>
                    <p class="text-[10px] font-black uppercase tracking-[0.5em] text-slate-400 mt-2">Mission: {{ $sprint->title }}</p>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('reports.sprint.pdf', $sprint) }}" class="btn-3d rounded-2xl bg-slate-900 px-8 py-4 text-[11px] font-black text-white uppercase tracking-widest shadow-2xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-fuchsia-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                Export PDF Log
            </a>
        </div>
    </div>

    <!-- RE-INTEGRATED BURN-DOWN CHART (ALWAYS VISIBLE & PREMIUM) -->
    <div class="mb-16 px-2 animate__animated animate__fadeIn">
        <div class="stats-banner-architect rounded-[4rem] p-12 relative overflow-hidden">
            <!-- Parallax blobs for the chart area -->
            <div class="parallax-floating-node h-64 w-64 bg-fuchsia-600 rounded-full top-[-50px] right-[-50px]"></div>

            <div class="relative z-10 grid lg:grid-cols-[1fr_350px] gap-12 items-center">
                <div>
                    <div class="flex items-center gap-4 mb-8">
                        <span class="h-2 w-2 rounded-full bg-fuchsia-500 animate-ping"></span>
                        <h2 class="text-xl font-black text-white uppercase tracking-[0.3em] italic">Execution Velocity Analyzer</h2>
                    </div>
                    <div class="h-[300px] w-full">
                        <canvas id="burndownChart"></canvas>
                    </div>
                </div>

                <div class="bg-white/5 backdrop-blur-xl rounded-[3rem] p-10 border border-white/10 flex flex-col justify-center text-center">
                    <p class="text-[10px] font-black text-fuchsia-400 uppercase tracking-widest mb-4">Remaining Effort</p>
                    <span class="text-7xl font-black text-white italic font-mono tracking-tighter">{{ $remainingHours }}<small class="text-2xl text-fuchsia-500 ml-1">H</small></span>
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <div class="flex justify-between text-[9px] font-black uppercase text-slate-500 tracking-widest">
                            <span>Target: 0h</span>
                            <span>Total: {{ $totalHours }}h</span>
                        </div>
                        <div class="w-full bg-white/10 h-2 rounded-full mt-3 overflow-hidden">
                            @php $percent = $totalHours > 0 ? round((($totalHours - $remainingHours) / $totalHours) * 100) : 0; @endphp
                            <div class="bg-gradient-to-r from-fuchsia-600 to-indigo-600 h-full shadow-[0_0_15px_#d946ef]" style="width: {{ $percent }}%"></div>
                        </div>
                        <p class="text-[10px] font-bold text-white mt-4 italic">{{ $percent }}% Synchronized</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KANBAN BOARD -->
    <div class="kanban-board-parallax grid grid-cols-1 md:grid-cols-3 gap-10 min-h-[700px] mb-20 px-2" id="parallax-container">
        @php
            $cols = [
                ['id' => 'todo-list', 'status' => 'To Do', 'label' => 'Backlog Stream', 'class' => 'column-todo', 'accent' => 'bg-slate-400'],
                ['id' => 'inprogress-list', 'status' => 'In Progress', 'label' => 'Neural Processing', 'class' => 'column-inprogress', 'accent' => 'bg-fuchsia-500'],
                ['id' => 'done-list', 'status' => 'Done', 'label' => 'Operation Complete', 'class' => 'column-done', 'accent' => 'bg-emerald-500'],
            ];
        @endphp

        @foreach($cols as $col)
            <div class="kanban-column-architect {{ $col['class'] }} rounded-[4rem] p-10 animate__animated animate__fadeInUp shadow-2xl">
                <div class="parallax-floating-node h-40 w-40 rounded-full {{ $col['accent'] }} top-10 right-10"></div>

                <div class="flex items-center justify-between mb-12 relative z-10">
                    <div>
                        <h2 class="text-xs font-black uppercase tracking-[0.5em] text-slate-900/40 mb-1">{{ $col['label'] }}</h2>
                        <div class="h-1 w-12 {{ $col['accent'] }} rounded-full"></div>
                    </div>
                    <span class="h-8 w-14 rounded-2xl bg-slate-950 flex items-center justify-center text-[10px] font-black text-white shadow-2xl border border-white/10 italic">
                        {{ $sprint->userStories->where('status', $col['status'])->count() }}
                    </span>
                </div>

                <div id="{{ $col['id'] }}" class="space-y-10 min-h-[500px] relative z-10" data-status="{{ $col['status'] }}">
                    @foreach($sprint->userStories->where('status', $col['status']) as $story)
                        @include('sprints.partials.kanban-card', ['story' => $story])
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Sortable & Parallax & Analytics Logic -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Chart.js Config - High Contrast Architect Style
            const ctx = document.getElementById('burndownChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($burndownLabels),
                    datasets: [
                        {
                            label: 'Ideal Path',
                            data: @json($idealData),
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 2,
                            borderDash: [10, 10],
                            pointRadius: 0,
                            fill: false,
                            tension: 0
                        },
                        {
                            label: 'Current Nodes',
                            data: @json($actualData),
                            borderColor: '#d946ef',
                            backgroundColor: 'rgba(217, 70, 239, 0.1)',
                            borderWidth: 5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#d946ef',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 3,
                            pointRadius: 8,
                            pointHoverRadius: 12,
                            shadowBlur: 20,
                            shadowColor: '#d946ef'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.05)' },
                            ticks: { color: '#64748b', font: { weight: 'bold' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b', font: { weight: 'bold' } }
                        }
                    }
                }
            });

            // 2. Parallax System
            const container = document.getElementById('parallax-container');
            const blobs = document.querySelectorAll('.parallax-floating-node');
            document.addEventListener('mousemove', (e) => {
                const x = (window.innerWidth / 2 - e.clientX) / 25;
                const y = (window.innerHeight / 2 - e.clientY) / 25;
                blobs.forEach(blob => { blob.style.transform = `translate(${x}px, ${y}px)`; });
            });

            // 3. Kanban Sortable Engine
            const columns = ['todo-list', 'inprogress-list', 'done-list'];
            columns.forEach(colId => {
                new Sortable(document.getElementById(colId), {
                    group: 'sprint-kanban',
                    animation: 500,
                    easing: "cubic-bezier(0.34, 1.56, 0.64, 1)",
                    ghostClass: 'kanban-ghost',
                    dragClass: 'kanban-card-drag',
                    onEnd: function (evt) {
                        updateStoryStatus(evt.item.getAttribute('data-id'), evt.to.getAttribute('data-status'));
                    }
                });
            });

            function updateStoryStatus(id, status) {
                fetch(`/user-stories/${id}/status`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ status: status })
                }).then(res => res.json()).then(data => {
                    if(data.success) { showNotification(`Neural Node Synced: ${status}`); }
                });
            }

            function showNotification(message) {
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-10 right-10 z-[200] bg-slate-950 text-white px-10 py-6 rounded-[2.5rem] shadow-[0_30px_70px_rgba(0,0,0,0.5)] border-l-8 border-fuchsia-600 animate__animated animate__fadeInRight flex items-center gap-5';
                toast.innerHTML = `<div class="h-10 w-10 bg-fuchsia-500/20 rounded-2xl flex items-center justify-center text-fuchsia-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg></div><div><p class="text-[10px] font-black uppercase tracking-widest text-fuchsia-500">Neural Alert</p><p class="text-sm font-bold mt-1">${message}</p></div>`;
                document.body.appendChild(toast);
                setTimeout(() => { toast.classList.replace('animate__fadeInRight', 'animate__fadeOutRight'); setTimeout(() => toast.remove(), 1000); }, 4000);
            }
        });
    </script>
@endsection
