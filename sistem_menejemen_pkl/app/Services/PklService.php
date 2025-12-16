<?php

namespace App\Services;

use App\Models\PklApplication;
use App\Models\PklAssessment;
use App\Models\PklJournal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PklService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function submitApplication(Request $request, User $user, array $data): PklApplication
    {
        return DB::transaction(function () use ($request, $user, $data) {
            $application = PklApplication::create([
                'user_nis' => $user->nis,
                'company_id' => $data['company_id'],
                'mentor_id' => $data['mentor_id'],
                'academic_year_id' => $data['academic_year_id'],
                'period_start' => $data['period_start'],
                'period_end' => $data['period_end'],
                'status' => 'submitted',
                'notes' => $data['notes'] ?? null,
            ]);

            $this->auditLogService->log($request, 'pkl.submit', PklApplication::class, (string) $application->id, [
                'company_id' => $application->company_id,
                'mentor_id' => $application->mentor_id,
            ]);

            return $application;
        });
    }

    public function updateStatus(Request $request, PklApplication $application, string $status, ?string $notes = null): PklApplication
    {
        $validStatuses = ['submitted', 'reviewed', 'approved', 'rejected', 'ongoing', 'completed'];

        if (!in_array($status, $validStatuses, true)) {
            throw ValidationException::withMessages([
                'status' => 'Status PKL tidak valid.',
            ]);
        }

        $before = $application->status;

        $application->status = $status;
        $application->notes = $notes;
        $application->save();

        $this->auditLogService->log($request, 'pkl.status_change', PklApplication::class, (string) $application->id, [
            'before' => $before,
            'after' => $status,
            'notes' => $notes,
        ]);

        return $application;
    }

    public function addJournal(Request $request, PklApplication $application, array $data): PklJournal
    {
        $journal = $application->journals()->create([
            'log_date' => $data['log_date'],
            'activity' => $data['activity'],
        ]);

        $this->auditLogService->log($request, 'pkl.journal_create', PklJournal::class, (string) $journal->id, [
            'application_id' => $application->id,
            'log_date' => $journal->log_date->toDateString(),
        ]);

        return $journal;
    }

    public function recordAssessment(Request $request, PklApplication $application, array $data): PklAssessment
    {
        return DB::transaction(function () use ($request, $application, $data) {
            $assessment = $application->assessment()->updateOrCreate(
                ['pkl_application_id' => $application->id],
                [
                    'assessor_name' => $data['assessor_name'],
                    'assessor_role' => $data['assessor_role'] ?? 'guru_pembimbing',
                    'score' => $data['score'],
                    'notes' => $data['notes'] ?? null,
                    'assessed_at' => $data['assessed_at'] ?? now(),
                ]
            );

            $this->auditLogService->log($request, 'pkl.assessment', PklAssessment::class, (string) $assessment->id, [
                'application_id' => $application->id,
                'score' => $assessment->score,
            ]);

            $this->updateStatus($request, $application, 'completed', $application->notes);

            return $assessment;
        });
    }
}

