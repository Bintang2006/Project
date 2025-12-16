<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function createUser(Request $request, array $data): User
    {
        $user = User::create([
            'nis' => $data['nis'],
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => $data['is_active'],
        ]);

        $this->auditLogService->log($request, 'user.create', User::class, $user->nis, [
            'nis' => $user->nis,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ]);

        return $user;
    }

    public function updateUser(Request $request, User $user, array $data): User
    {
        $before = [
            'full_name' => $user->full_name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ];

        $user->fill([
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'role' => $data['role'],
            'is_active' => $data['is_active'],
        ]);

        $user->save();

        $after = [
            'full_name' => $user->full_name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ];

        $this->auditLogService->log($request, 'user.update', User::class, $user->nis, [
            'before' => $before,
            'after' => $after,
        ]);

        return $user;
    }

    public function resetPassword(Request $request, User $user, string $newPassword): void
    {
        $user->password = Hash::make($newPassword);
        $user->save();

        $this->auditLogService->log($request, 'user.reset_password', User::class, $user->nis);
    }

    public function setActiveStatus(Request $request, User $user, bool $isActive): User
    {
        $user->is_active = $isActive;
        $user->save();

        $this->auditLogService->log($request, $isActive ? 'user.activate' : 'user.deactivate', User::class, $user->nis);

        return $user;
    }
}
