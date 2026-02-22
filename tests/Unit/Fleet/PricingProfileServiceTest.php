<?php

namespace Tests\Unit\Fleet;

use App\Models\FinancingTerm;
use App\Services\Fleet\PricingProfileService;
use Tests\TestCase;

class PricingProfileServiceTest extends TestCase
{
    public function test_it_computes_pricing_rates_from_monthly_costs(): void
    {
        $term = new FinancingTerm([
            'insurance_monthly' => 300000,
            'maintenance_reserve_monthly' => 250000,
            'tyre_reserve_monthly' => 150000,
            'target_km_per_month' => 2000,
            'billing_days_per_month' => 25,
        ]);

        $pricing = app(PricingProfileService::class)->compute($term, 1200000);

        $this->assertSame(1500000.0, $pricing['fixed_monthly_cost']);
        $this->assertSame(400000.0, $pricing['variable_monthly_cost']);
        $this->assertSame(200.0, $pricing['variable_rate_per_km']);
        $this->assertSame(60000.0, $pricing['fixed_daily_rate']);
    }
}
