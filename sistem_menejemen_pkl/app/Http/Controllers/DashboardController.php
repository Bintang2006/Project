<?php

namespace App\Http\Controllers;

use App\Models\PklApplication;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $latestApplication = PklApplication::where('user_nis', $user->nis)
            ->with(['company', 'mentor', 'academicYear', 'assessment'])
            ->latest()
            ->first();

        return view('dashboard', [
            'latestApplication' => $latestApplication,
        ]);
    }
}

