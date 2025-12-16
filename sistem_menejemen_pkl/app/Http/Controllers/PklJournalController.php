<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePklJournalRequest;
use App\Models\PklApplication;
use App\Services\PklService;
use Illuminate\Support\Facades\Auth;

class PklJournalController extends Controller
{
    public function store(StorePklJournalRequest $request, PklApplication $pklApplication, PklService $service)
    {
        $this->authorizeOwner($pklApplication);

        $service->addJournal($request, $pklApplication, $request->validated());

        return redirect()->route('pkl.applications.show', $pklApplication);
    }

    private function authorizeOwner(PklApplication $application): void
    {
        if ($application->user_nis !== Auth::user()->nis) {
            abort(403);
        }
    }
}

