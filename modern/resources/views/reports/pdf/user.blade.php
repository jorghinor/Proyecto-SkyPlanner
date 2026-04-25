<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Profile: {{ $user->username }}</title>
    <style>
        @page { margin: 0cm; }
        body {
            font-family: 'Helvetica', sans-serif;
            margin: 0;
            padding: 40px;
            color: #334155;
        }
        .header {
            background: #0f172a;
            color: #fff;
            padding: 40px;
            margin: -40px -40px 40px -40px;
        }
        .photo {
            width: 100px;
            height: 100px;
            border-radius: 20px;
            border: 4px solid #d946ef;
            float: left;
            margin-right: 20px;
        }
        .user-info {
            float: left;
        }
        .title {
            font-size: 24px;
            font-weight: 900;
            margin: 0;
        }
        .badge {
            display: inline-block;
            background: #d946ef;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th {
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            border-bottom: 2px solid #f1f5f9;
            padding: 10px;
        }
        td {
            padding: 15px 10px;
            font-size: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .project-tag {
            font-size: 9px;
            background: #f8fafc;
            padding: 2px 6px;
            border-radius: 4px;
            color: #d946ef;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($user->profile_photo_path)
            <!-- En PDF usamos la ruta absoluta del servidor para imágenes -->
            <img src="{{ public_path('storage/' . $user->profile_photo_path) }}" class="photo">
        @else
            <div class="photo" style="background: #1e293b; text-align: center; line-height: 100px; font-size: 40px; font-weight: bold;">
                {{ substr($user->first_name, 0, 1) }}
            </div>
        @endif
        <div class="user-info">
            <h1 class="title">{{ $user->first_name }} {{ $user->last_name }}</h1>
            <p style="margin: 5px 0; color: #94a3b8;">{{ $user->email }}</p>
            <div class="badge">{{ $user->is_super_admin ? 'Architect' : 'Operator' }}</div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <h2 style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Current Tactical Load</h2>
    <table>
        <thead>
            <tr>
                <th>Project / Task</th>
                <th>Status</th>
                <th>Estimated</th>
            </tr>
        </thead>
        <tbody>
            @foreach($user->tasks as $task)
                <tr>
                    <td>
                        <span class="project-tag">{{ $task->userStory->project->name }}</span><br/>
                        <strong>{{ $task->title }}</strong>
                    </td>
                    <td style="text-transform: uppercase; font-weight: bold; color: #d946ef;">{{ $task->status }}</td>
                    <td style="font-family: monospace;">{{ $task->estimated_hours }}h</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="position: fixed; bottom: 30px; text-align: center; width: 100%; font-size: 9px; color: #94a3b8;">
        Official Team Node Record | SKYPLANNER PRO v3.0
    </div>
</body>
</html>
