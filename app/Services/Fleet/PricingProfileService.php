<?php

namespace App\Services\Fleet;

use App\Models\FinancingTerm;

class PricingProfileService
{
    public function compute(FinancingTerm $term, float $installmentAmount): array
    {
        $fixedMonthly = $installmentAmount + (float) $term->insurance_monthly;
        $variableMonthly = (float) $term->maintenance_reserve_monthly + (float) $term->tyre_reserve_monthly;
        $targetKm = max(1, (int) $term->target_km_per_month);
        $billingDays = max(1, (int) $term->billing_days_per_month);

        return [
            'fixed_monthly_cost' => round($fixedMonthly, 2),
            'variable_monthly_cost' => round($variableMonthly, 2),
            'target_km_per_month' => $targetKm,
            'billing_days_per_month' => $billingDays,
            'variable_rate_per_km' => round($variableMonthly / $targetKm, 4),
            'fixed_daily_rate' => round($fixedMonthly / $billingDays, 4),
            'calculation_metadata' => [
                'formula' => 'variable_rate_per_km = variable_monthly_cost / target_km_per_month; fixed_daily_rate = fixed_monthly_cost / billing_days_per_month',
            ],
        ];
    }
}
