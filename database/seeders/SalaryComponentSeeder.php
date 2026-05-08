<?php

namespace Database\Seeders;

use App\Models\SalaryComponent;
use Illuminate\Database\Seeder;

class SalaryComponentSeeder extends Seeder
{
    public function run(): void
    {
        $components = [
            ['name' => 'Transport Allowance', 'type' => 'allowance', 'is_fixed' => true, 'description' => 'Monthly transport allowance'],
            ['name' => 'Housing Allowance', 'type' => 'allowance', 'is_fixed' => true, 'description' => 'Monthly housing allowance'],
            ['name' => 'Meal Allowance', 'type' => 'allowance', 'is_fixed' => true, 'description' => 'Monthly meal allowance'],
            ['name' => 'Communication Allowance', 'type' => 'allowance', 'is_fixed' => true, 'description' => 'Monthly phone/internet allowance'],
            ['name' => 'Performance Bonus', 'type' => 'bonus', 'is_fixed' => false, 'description' => 'Variable performance bonus'],
            ['name' => 'Annual Bonus (THR)', 'type' => 'bonus', 'is_fixed' => false, 'description' => 'Tunjangan Hari Raya'],
        ];

        foreach ($components as $comp) {
            SalaryComponent::firstOrCreate(['name' => $comp['name']], $comp);
        }
    }
}
