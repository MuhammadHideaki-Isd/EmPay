<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'checkin_deadline', 'value' => '08:00', 'description' => 'Standard check-in deadline (HH:MM)'],
            ['key' => 'checkout_standard', 'value' => '17:00', 'description' => 'Standard check-out time (HH:MM)'],
            ['key' => 'late_penalty_per_minute', 'value' => '5000', 'description' => 'Deduction per late minute in IDR'],
            ['key' => 'overtime_multiplier', 'value' => '1.5', 'description' => 'Overtime hourly rate multiplier'],
            ['key' => 'working_days_per_month', 'value' => '22', 'description' => 'Standard working days per month'],
            ['key' => 'working_hours_per_day', 'value' => '8', 'description' => 'Standard working hours per day'],
            ['key' => 'company_name', 'value' => 'PT EmpPay Indonesia', 'description' => 'Company name for payslips'],
            ['key' => 'company_address', 'value' => 'Jl. Sudirman No. 1, Jakarta', 'description' => 'Company address'],
            ['key' => 'currency_symbol', 'value' => 'Rp', 'description' => 'Currency symbol'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
