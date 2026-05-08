<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryComponent extends Model
{
    protected $fillable = ['name', 'type', 'is_fixed', 'description'];

    protected $casts = [
        'is_fixed' => 'boolean',
    ];

    public function salaryDetails(): HasMany
    {
        return $this->hasMany(SalaryDetail::class);
    }

    public function payslipDetails(): HasMany
    {
        return $this->hasMany(PayslipDetail::class);
    }
}
