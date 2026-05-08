<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    protected $fillable = ['name', 'rate', 'ptkp', 'is_active', 'effective_date'];

    protected $casts = [
        'rate' => 'decimal:4',
        'ptkp' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_date' => 'date',
    ];

    public static function active(): ?self
    {
        return static::where('is_active', true)
            ->orderByDesc('effective_date')
            ->first();
    }
}
