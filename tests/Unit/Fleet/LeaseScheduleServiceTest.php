<?php

namespace Tests\Unit\Fleet;

use App\Models\FinancingTerm;
use App\Services\Fleet\LeaseScheduleService;
use Carbon\Carbon;
use Tests\TestCase;

class LeaseScheduleServiceTest extends TestCase
{
    public function test_it_generates_full_amortization_schedule(): void
    {
        $term = new FinancingTerm([
            'purchase_price' => 10000000,
            'down_payment' => 1000000,
            'fees' => 500000,
            'interest_rate_annual' => 24,
            'tenor_months' => 12,
            'start_date' => Carbon::parse('2026-01-01'),
        ]);

        $rows = app(LeaseScheduleService::class)->generate($term);

        $this->assertCount(12, $rows);
        $this->assertEquals(0.0, $rows[11]['closing_balance']);
    }
}
