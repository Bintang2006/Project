<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePklApplicationRequest;
use App\Models\AcademicYear;
use App\Models\Company;
use App\Models\Mentor;
use App\Models\PklApplication;
use App\Services\PklService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PklApplicationController extends Controller
{
    public function index()
    {
        $applications = Auth::user()
            ->pklApplications()
            ->with(['company', 'mentor', 'academicYear', 'assessment'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pkl.applications.index', compact('applications'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $mentors = Mentor::orderBy('name')->get();
        $years = AcademicYear::where('is_active', true)->orderByDesc('start_date')->get();

        return view('pkl.applications.create', compact('companies', 'mentors', 'years'));
    }

    public function store(StorePklApplicationRequest $request, PklService $service)
    {
        $service->submitApplication($request, Auth::user(), $request->validated());

        return redirect()->route('pkl.applications.index');
    }

    public function show(PklApplication $pklApplication)
    {
        $this->authorizeOwner($pklApplication);

        $pklApplication->load(['company', 'mentor', 'academicYear', 'journals', 'assessment']);

        return view('pkl.applications.show', [
            'application' => $pklApplication,
        ]);
    }

    private function authorizeOwner(PklApplication $application): void
    {
        if ($application->user_nis !== Auth::user()->nis) {
            abort(403);
        }
    }
}

