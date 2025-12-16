<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Models\Company;
use App\Services\MasterDataService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $companies = Company::query()
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.companies.index', [
            'companies' => $companies,
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    public function store(StoreCompanyRequest $request, MasterDataService $service)
    {
        $service->storeCompany($request, $request->validated());

        return redirect()->route('admin.companies.index');
    }

    public function edit(Company $company)
    {
        return view('admin.companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company, MasterDataService $service)
    {
        $service->updateCompany($request, $company, $request->validated());

        return redirect()->route('admin.companies.index');
    }

    public function destroy(Request $request, Company $company, MasterDataService $service)
    {
        $service->deleteCompany($request, $company);

        return redirect()->route('admin.companies.index');
    }
}

