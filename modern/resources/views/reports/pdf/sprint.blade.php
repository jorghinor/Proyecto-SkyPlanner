<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sprint Report: {{ $sprint->title }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 20px;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px solid #d946ef;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
        }
        .stats-container {
            width: 100%;
            margin-bottom: 20px;
        }
        .chart-box {
            width: 48%;
            display: inline-block;
            text-align: center;
            vertical-align: top;
            border: 1px solid #f1f5f9;
            padding: 10px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .data-table th {
            background-color: #f8fafc;
            color: #701a75;
            font-size: 9px;
            text-transform: uppercase;
            padding: 6px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .data-table td {
            padding: 8px 6px;
            border-bottom: 1px solid #f1f5f9;
        }
        .story-section {
            margin-top: 20px;
            page-break-before: auto;
        }
        .story-item {
            margin-bottom: 15px;
            padding: 12px;
            background-color: #fdf4ff;
            border-left: 4px solid #d946ef;
        }
        .task-list {
            margin-top: 8px;
            padding-left: 20px;
            border-top: 1px dashed #d946ef;
            padding-top: 5px;
        }
        .task-item {
            font-size: 9px;
            color: #475569;
            margin-bottom: 3px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 5px;
        }
        .badge {
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-purple { background-color: #f5d0fe; color: #701a75; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <div class="title">Sprint Report</div>
                <div style="font-size: 10px; color: #64748b; font-weight: bold; text-transform: uppercase;">
                    ID: {{ $sprint->id }} | Mission: {{ $sprint->title }}
                </div>
            </td>
            <td style="text-align: right;">
                <div style="font-weight: bold; font-size: 9px; color: #94a3b8;">{{ date('d M Y, H:i') }}</div>
                <div style="font-size: 11px; color: #d946ef; font-weight: bold;">Project: {{ $sprint->release->project->name }}</div>
            </td>
        </tr>
    </table>

    <!-- Charts Section -->
    <div class="stats-container">
        <div class="chart-box">
            <div style="font-size: 9px; font-weight: bold; color: #d946ef; margin-bottom: 5px; text-transform: uppercase;">Scope Distribution</div>
            <img src="{{ $pieChartUrl }}" width="230">
        </div>
        <div class="chart-box" style="margin-left: 15px;">
            <div style="font-size: 9px; font-weight: bold; color: #d946ef; margin-bottom: 5px; text-transform: uppercase;">Status Breakdown</div>
            <img src="{{ $barChartUrl }}" width="230">
        </div>
    </div>

    <!-- Summary Tables -->
    <table style="width: 100%; border-spacing: 15px 0;">
        <tr>
            <td style="width: 50%; vertical-align: top; padding: 0;">
                <table class="data-table">
                    <thead>
                        <tr><th>Scope</th><th style="text-align: center;">Count</th></tr>
                    </thead>
                    <tbody>
                        @foreach($scopeStats as $stat)
                            <tr><td>{{ $stat->scope }}</td><td style="text-align: center; font-weight: bold;">{{ $stat->count }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
            <td style="width: 50%; vertical-align: top; padding: 0;">
                <table class="data-table">
                    <thead>
                        <tr><th>Status</th><th style="text-align: center;">Count</th></tr>
                    </thead>
                    <tbody>
                        @foreach($statusStats as $stat)
                            <tr><td>{{ $stat->status }}</td><td style="text-align: center; font-weight: bold;">{{ $stat->count }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <!-- Operational Data -->
    <div class="story-section">
        <h3 style="text-transform: uppercase; font-size: 11px; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; color: #0f172a;">Detailed Operational Breakdown</h3>
        @foreach($sprint->userStories as $story)
            <div class="story-item">
                <div style="font-weight: bold; font-size: 12px; color: #0f172a;">{{ $story->title }}</div>
                <div style="font-size: 8px; margin: 4px 0; color: #d946ef; font-weight: bold;">
                    STATUS: {{ strtoupper($story->status) }} | PRIORITY: {{ strtoupper($story->priority ?? 'NONE') }} | LOAD: {{ $story->estimated_hours }}h
                </div>
                <div style="font-size: 9px; color: #475569; line-height: 1.3;">{{ $story->description }}</div>

                @if($story->tasks->count() > 0)
                    <div class="task-list">
                        <div style="font-size: 8px; font-weight: bold; color: #701a75; margin-bottom: 3px;">TASKS:</div>
                        @foreach($story->tasks as $task)
                            <div class="task-item">
                                • [{{ strtoupper($task->status) }}] {{ $task->title }} ({{ $task->hours_worked }}h worked)
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="footer">
        CONFIDENTIAL RECORD | Generated by SKYPLANNER PRO ENGINE v3.0 | Secure Node: {{ request()->ip() }}
    </div>
</body>
</html>
