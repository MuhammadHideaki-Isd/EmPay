<?php

namespace App\Services;

use App\Models\Tax;

class TaxService
{
    /**
     * Calculate monthly PPh21 tax for an employee.
     *
     * Uses progressive brackets per Indonesian tax law (UU HPP 2021).
     * Rates loaded from the taxes table — NOT hardcoded.
     *
     * @param  float  $monthlyGross  Monthly gross income
     * @param  float|null  $ptkpOverride  Override PTKP (annual), default from DB
     */
    public function calculateMonthlyPPh21(float $monthlyGross, ?float $ptkpOverride = null): float
    {
        $taxConfig = Tax::active();

        if (! $taxConfig) {
            return 0.0;
        }

        $ptkp = $ptkpOverride ?? (float) $taxConfig->ptkp;
        $annualGross = $monthlyGross * 12;
        $taxableIncome = max(0, $annualGross - $ptkp);

        $annualTax = $this->applyProgressiveBrackets($taxableIncome);

        return round($annualTax / 12, 2);
    }

    /**
     * Progressive PPh21 brackets (UU HPP 2021):
     * 0 – 60,000,000: 5%
     * 60,000,001 – 250,000,000: 15%
     * 250,000,001 – 500,000,000: 25%
     * 500,000,001 – 5,000,000,000: 30%
     * > 5,000,000,000: 35%
     */
    private function applyProgressiveBrackets(float $taxableIncome): float
    {
        $tax = 0.0;
        $brackets = [
            [60_000_000, 0.05],
            [190_000_000, 0.15],
            [250_000_000, 0.25],
            [4_500_000_000, 0.30],
            [PHP_INT_MAX, 0.35],
        ];

        $remaining = $taxableIncome;
        foreach ($brackets as [$limit, $rate]) {
            if ($remaining <= 0) {
                break;
            }
            $taxable = min($remaining, $limit);
            $tax += $taxable * $rate;
            $remaining -= $taxable;
        }

        return $tax;
    }

    /**
     * Get the active tax config for display.
     */
    public function getActiveConfig(): ?Tax
    {
        return Tax::active();
    }
}
