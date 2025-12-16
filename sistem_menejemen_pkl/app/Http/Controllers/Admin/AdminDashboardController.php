<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PklApplication;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $this->authorize('viewAny', User::class);

        $userCount = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $pendingApplications = PklApplication::whereIn('status', ['submitted', 'reviewed'])->count();
        $ongoingApplications = PklApplication::where('status', 'ongoing')->count();
        $recentLogs = AuditLog::latest()->limit(5)->get();

        return view('admin.dashboard', [
            'userCount' => $userCount,
            'activeUsers' => $activeUsers,
            'pendingApplications' => $pendingApplications,
            'ongoingApplications' => $ongoingApplications,
            'recentLogs' => $recentLogs,
        ]);
    }
}

