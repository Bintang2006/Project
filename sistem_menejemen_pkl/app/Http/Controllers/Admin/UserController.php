<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Requests\Admin\ResetUserPasswordRequest;
use App\Models\AcademicYear;
use App\Models\User;
use App\Services\UserManagementService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role');
        $status = $request->query('status');

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nis', 'like', "%{$q}%")
                        ->orWhere('full_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when(in_array($role, ['admin', 'user'], true), fn ($query) => $query->where('role', $role))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'q' => $q,
            'role' => $role,
            'status' => $status,
        ]);
    }

    public function create()
    {
        $this->authorize('create', User::class);

        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();

        return view('admin.users.create', [
            'academicYears' => $academicYears,
        ]);
    }

    public function store(StoreUserRequest $request, UserManagementService $service)
    {
        $this->authorize('create', User::class);

        $data = $request->validated();

        $service->createUser($request, $data);

        return redirect()->route('admin.users.index');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();

        return view('admin.users.edit', [
            'user' => $user,
            'academicYears' => $academicYears,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user, UserManagementService $service)
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        $service->updateUser($request, $user, $data);

        return redirect()->route('admin.users.edit', $user);
    }

    public function editPassword(User $user)
    {
        $this->authorize('resetPassword', $user);

        return view('admin.users.password', [
            'user' => $user,
        ]);
    }

    public function updatePassword(ResetUserPasswordRequest $request, User $user, UserManagementService $service)
    {
        $this->authorize('resetPassword', $user);

        $data = $request->validated();

        $service->resetPassword($request, $user, $data['password']);

        return redirect()->route('admin.users.edit', $user);
    }

    public function updateStatus(Request $request, User $user, UserManagementService $service)
    {
        $this->authorize('toggleActive', $user);

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $service->setActiveStatus($request, $user, (bool) $data['is_active']);

        return redirect()->route('admin.users.index');
    }
}
