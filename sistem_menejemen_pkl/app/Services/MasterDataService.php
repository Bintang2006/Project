<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Company;
use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterDataService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function storeCompany(Request $request, array $data): Company
    {
        $company = Company::create($data);

        $this->auditLogService->log($request, 'company.create', Company::class, (string) $company->id, [
            'name' => $company->name,
        ]);

        return $company;
    }

    public function updateCompany(Request $request, Company $company, array $data): Company
    {
        $before = $company->only(['name', 'address', 'contact_person', 'contact_phone']);

        $company->fill($data)->save();

        $this->auditLogService->log($request, 'company.update', Company::class, (string) $company->id, [
            'before' => $before,
            'after' => $company->only(['name', 'address', 'contact_person', 'contact_phone']),
        ]);

        return $company;
    }

    public function deleteCompany(Request $request, Company $company): void
    {
        $companyId = $company->id;
        $company->delete();

        $this->auditLogService->log($request, 'company.delete', Company::class, (string) $companyId);
    }

    public function storeMentor(Request $request, array $data): Mentor
    {
        $mentor = Mentor::create($data);

        $this->auditLogService->log($request, 'mentor.create', Mentor::class, (string) $mentor->id, [
            'name' => $mentor->name,
        ]);

        return $mentor;
    }

    public function updateMentor(Request $request, Mentor $mentor, array $data): Mentor
    {
        $before = $mentor->only(['name', 'email', 'phone']);
        $mentor->fill($data)->save();

        $this->auditLogService->log($request, 'mentor.update', Mentor::class, (string) $mentor->id, [
            'before' => $before,
            'after' => $mentor->only(['name', 'email', 'phone']),
        ]);

        return $mentor;
    }

    public function deleteMentor(Request $request, Mentor $mentor): void
    {
        $id = $mentor->id;
        $mentor->delete();

        $this->auditLogService->log($request, 'mentor.delete', Mentor::class, (string) $id);
    }

    public function storeAcademicYear(Request $request, array $data): AcademicYear
    {
        return DB::transaction(function () use ($request, $data) {
            if (!empty($data['is_active'])) {
                AcademicYear::where('is_active', true)->update(['is_active' => false]);
            }

            $year = AcademicYear::create($data);

            $this->auditLogService->log($request, 'academic_year.create', AcademicYear::class, (string) $year->id, [
                'name' => $year->name,
            ]);

            return $year;
        });
    }

    public function updateAcademicYear(Request $request, AcademicYear $year, array $data): AcademicYear
    {
        return DB::transaction(function () use ($request, $year, $data) {
            $before = $year->only(['name', 'start_date', 'end_date', 'is_active']);

            if (!empty($data['is_active'])) {
                AcademicYear::where('is_active', true)->where('id', '!=', $year->id)->update(['is_active' => false]);
            }

            $year->fill($data)->save();

            $this->auditLogService->log($request, 'academic_year.update', AcademicYear::class, (string) $year->id, [
                'before' => $before,
                'after' => $year->only(['name', 'start_date', 'end_date', 'is_active']),
            ]);

            return $year;
        });
    }

    public function deleteAcademicYear(Request $request, AcademicYear $year): void
    {
        $id = $year->id;
        $year->delete();

        $this->auditLogService->log($request, 'academic_year.delete', AcademicYear::class, (string) $id);
    }
}

