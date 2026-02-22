<?php

namespace Tests\Feature\Fleet;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TruckManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_ops_user_can_create_truck_and_generate_schedule(): void
    {
        $this->seed();
        $ops = User::where('email', 'ops@cln.test')->firstOrFail();

        $response = $this->actingAs($ops)->post(route('fleet.trucks.store'), [
            'registration_number' => 'ABJ-999XY',
            'make' => 'Volvo',
            'model' => 'FMX',
            'purchase_price' => 50000000,
            'down_payment' => 5000000,
            'interest_rate_annual' => 18,
            'tenor_months' => 24,
            'fees' => 0,
            'insurance_monthly' => 150000,
            'maintenance_reserve_monthly' => 200000,
            'tyre_reserve_monthly' => 100000,
            'target_km_per_month' => 3000,
            'billing_days_per_month' => 30,
            'start_date' => '2026-01-01',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('trucks', ['registration_number' => 'ABJ-999XY']);
        $this->assertDatabaseHas('financing_terms', ['tenor_months' => 24]);
        $this->assertDatabaseHas('truck_pricing_profiles', ['target_km_per_month' => 3000]);
        $this->assertDatabaseCount('lease_rental_schedules', 24 + 48); // includes seeded truck
    }
}
