<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $action = $request->query('action');
        $actor = $request->query('actor');

        $logs = AuditLog::query()
            ->when($action, fn ($query) => $query->where('action', 'like', "%{$action}%"))
            ->when($actor, fn ($query) => $query->where('actor_nis', $actor))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'action' => $action,
            'actor' => $actor,
        ]);
    }
}

