<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    public function view(User $user, Employee $employee): bool
    {
        return $user->isAdmin() || $user->isHR()
            || ($user->isEmployee() && $user->employee?->id === $employee->id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->isAdmin();
    }
}
