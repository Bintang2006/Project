<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAcademicYearRequest;
use App\Http\Requests\Admin\UpdateAcademicYearRequest;
use App\Models\AcademicYear;
use App\Services\MasterDataService;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderByDesc('is_active')->orderByDesc('start_date')->paginate(15);

        return view('admin.academic-years.index', compact('years'));
    }

    public function create()
    {
        return view('admin.academic-years.create');
    }

    public function store(StoreAcademicYearRequest $request, MasterDataService $service)
    {
        $service->storeAcademicYear($request, $request->validated());

        return redirect()->route('admin.academic-years.index');
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('admin.academic-years.edit', ['year' => $academicYear]);
    }

    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear, MasterDataService $service)
    {
        $service->updateAcademicYear($request, $academicYear, $request->validated());

        return redirect()->route('admin.academic-years.index');
    }

    public function destroy(Request $request, AcademicYear $academicYear, MasterDataService $service)
    {
        $service->deleteAcademicYear($request, $academicYear);

        return redirect()->route('admin.academic-years.index');
    }
}

