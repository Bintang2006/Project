<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePklStatusRequest;
use App\Http\Requests\Admin\StorePklAssessmentRequest;
use App\Models\PklApplication;
use App\Services\PklService;
use Illuminate\Http\Request;

class PklController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $applications = PklApplication::with(['user', 'company', 'mentor', 'academicYear'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pkl.index', [
            'applications' => $applications,
            'status' => $status,
        ]);
    }

    public function show(PklApplication $pklApplication)
    {
        $pklApplication->load(['user', 'company', 'mentor', 'academicYear', 'journals', 'assessment']);

        return view('admin.pkl.show', [
            'application' => $pklApplication,
        ]);
    }

    public function updateStatus(UpdatePklStatusRequest $request, PklApplication $pklApplication, PklService $service)
    {
        $service->updateStatus($request, $pklApplication, $request->validated()['status'], $request->validated()['notes'] ?? null);

        return back();
    }

    public function storeAssessment(StorePklAssessmentRequest $request, PklApplication $pklApplication, PklService $service)
    {
        $service->recordAssessment($request, $pklApplication, $request->validated());

        return back();
    }
}

