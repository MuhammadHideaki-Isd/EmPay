<?php

namespace Database\Seeders;

use App\Models\BpjsConfiguration;
use Illuminate\Database\Seeder;

class BpjsSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            [
                'name' => 'BPJS Kesehatan - Employee',
                'type' => 'kesehatan_employee',
                'rate' => 0.0100,
                'max_salary_cap' => 12000000.00,
                'effective_date' => '2024-01-01',
            ],
            [
                'name' => 'BPJS Kesehatan - Employer',
                'type' => 'kesehatan_employer',
                'rate' => 0.0400,
                'max_salary_cap' => 12000000.00,
                'effective_date' => '2024-01-01',
            ],
            [
                'name' => 'JHT - Employee',
                'type' => 'jht_employee',
                'rate' => 0.0200,
                'max_salary_cap' => null,
                'effective_date' => '2024-01-01',
            ],
            [
                'name' => 'JHT - Employer',
                'type' => 'jht_employer',
                'rate' => 0.0370,
                'max_salary_cap' => null,
                'effective_date' => '2024-01-01',
            ],
            [
                'name' => 'JKK - Employer',
                'type' => 'jkk',
                'rate' => 0.0024,
                'max_salary_cap' => null,
                'effective_date' => '2024-01-01',
            ],
            [
                'name' => 'JKM - Employer',
                'type' => 'jkm',
                'rate' => 0.0030,
                'max_salary_cap' => null,
                'effective_date' => '2024-01-01',
            ],
        ];

        foreach ($configs as $config) {
            BpjsConfiguration::firstOrCreate(
                ['type' => $config['type'], 'effective_date' => $config['effective_date']],
                array_merge($config, ['is_active' => true])
            );
        }
    }
}
