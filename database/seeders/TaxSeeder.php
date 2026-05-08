<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    public function run(): void
    {
        // PPh21 simplified — 5% rate, PTKP TK/0 = 54,000,000/year
        Tax::firstOrCreate(
            ['name' => 'PPh21', 'effective_date' => '2024-01-01'],
            [
                'rate' => 0.0500,
                'ptkp' => 54000000.00,
                'is_active' => true,
            ]
        );
    }
}
