<?php

namespace App\Services;

use App\Models\BpjsConfiguration;

class BPJSService
{
    /**
     * Calculate all BPJS contributions for a given salary.
     *
     * Returns:
     * - employee_total: sum of employee-borne contributions
     * - employer_total: sum of employer-borne contributions
     * - breakdown: keyed by type
     */
    public function calculate(float $salary): array
    {
        $configs = BpjsConfiguration::allActive();
        $breakdown = [];
        $employeeTotal = 0.0;
        $employerTotal = 0.0;

        foreach ($configs as $config) {
            $base = $salary;

            // Apply salary cap if set
            if ($config->max_salary_cap !== null && $base > (float) $config->max_salary_cap) {
                $base = (float) $config->max_salary_cap;
            }

            $amount = round($base * (float) $config->rate, 2);
            $breakdown[$config->type] = [
                'name' => $config->name,
                'rate' => (float) $config->rate,
                'base' => $base,
                'amount' => $amount,
            ];

            // Categorize employee vs employer
            if (in_array($config->type, ['kesehatan_employee', 'jht_employee'])) {
                $employeeTotal += $amount;
            } else {
                $employerTotal += $amount;
            }
        }

        return [
            'employee_total' => round($employeeTotal, 2),
            'employer_total' => round($employerTotal, 2),
            'breakdown' => $breakdown,
        ];
    }
}
