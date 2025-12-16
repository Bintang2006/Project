<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMentorRequest;
use App\Http\Requests\Admin\UpdateMentorRequest;
use App\Models\Mentor;
use App\Services\MasterDataService;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $mentors = Mentor::query()
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.mentors.index', [
            'mentors' => $mentors,
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('admin.mentors.create');
    }

    public function store(StoreMentorRequest $request, MasterDataService $service)
    {
        $service->storeMentor($request, $request->validated());

        return redirect()->route('admin.mentors.index');
    }

    public function edit(Mentor $mentor)
    {
        return view('admin.mentors.edit', compact('mentor'));
    }

    public function update(UpdateMentorRequest $request, Mentor $mentor, MasterDataService $service)
    {
        $service->updateMentor($request, $mentor, $request->validated());

        return redirect()->route('admin.mentors.index');
    }

    public function destroy(Request $request, Mentor $mentor, MasterDataService $service)
    {
        $service->deleteMentor($request, $mentor);

        return redirect()->route('admin.mentors.index');
    }
}

