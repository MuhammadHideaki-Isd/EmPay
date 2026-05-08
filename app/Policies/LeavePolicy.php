<?php

namespace App\Policies;

use App\Models\Leave;
use App\Models\User;

class LeavePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    public function view(User $user, Leave $leave): bool
    {
        return $user->isAdmin() || $user->isHR()
            || ($user->isEmployee() && $user->employee?->id === $leave->employee_id);
    }

    public function create(User $user): bool
    {
        return true; // All roles can submit leave requests
    }

    public function approve(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }
}
