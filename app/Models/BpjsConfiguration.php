<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class BpjsConfiguration extends Model
{
    protected $fillable = ['name', 'type', 'rate', 'max_salary_cap', 'is_active', 'effective_date'];

    protected $casts = [
        'rate' => 'decimal:4',
        'max_salary_cap' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_date' => 'date',
    ];

    public static function activeByType(string $type): ?self
    {
        return static::where('type', $type)
            ->where('is_active', true)
            ->orderByDesc('effective_date')
            ->first();
    }

    public static function allActive(): Collection
    {
        return static::where('is_active', true)
            ->orderBy('type')
            ->get();
    }
}
