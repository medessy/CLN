<?php

namespace Tests\Unit\Configuration;

use Tests\TestCase;

class ClnDefaultsTest extends TestCase
{
    public function test_settlement_defaults_are_defined(): void
    {
        $this->assertSame(30, config('cln.billing.days_per_month'));
        $this->assertSame(3000, config('cln.billing.target_km_per_month'));
        $this->assertSame('ceil', config('cln.billing.billable_day_rounding_policy'));
    }

    public function test_tax_defaults_are_defined(): void
    {
        $this->assertSame(0.075, config('cln.tax.vat_rate'));
        $this->assertTrue(config('cln.tax.wht_double_rate_if_no_tin'));
    }
}
