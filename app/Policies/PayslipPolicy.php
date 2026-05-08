<?php

namespace App\Policies;

use App\Models\Payslip;
use App\Models\User;

class PayslipPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    public function view(User $user, Payslip $payslip): bool
    {
        if ($user->isAdmin() || $user->isHR()) {
            return true;
        }

        // Employees can only see their own payslip
        return $user->isEmployee()
            && $user->employee?->id === $payslip->employee_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    public function confirm(User $user): bool
    {
        return $user->isAdmin() || $user->isHR();
    }
}
