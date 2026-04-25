<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $action = $request->query('action');

        $logs = ActivityLog::query()
            ->with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('description', 'ilike', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('username', 'ilike', "%{$search}%");
                      });
            })
            ->when($action, function ($query) use ($action) {
                $query->where('action', $action);
            })
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('audit-logs.index', [
            'logs' => $logs,
            'search' => $search,
            'selectedAction' => $action,
        ]);
    }
}
