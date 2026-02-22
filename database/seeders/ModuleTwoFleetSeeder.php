<?php

namespace Database\Seeders;

use App\Models\FinancingTerm;
use App\Models\LeaseRentalSchedule;
use App\Models\Truck;
use App\Models\TruckAvailabilityWindow;
use App\Models\TruckPricingProfile;
use App\Models\User;
use App\Services\Fleet\LeaseScheduleService;
use App\Services\Fleet\PricingProfileService;
use Illuminate\Database\Seeder;

class ModuleTwoFleetSeeder extends Seeder
{
    public function run(): void
    {
        $ops = User::where('email', 'ops@cln.test')->first();
        if (! $ops || ! $ops->current_company_id || ! $ops->current_group_id) {
            return;
        }

        $truck = Truck::updateOrCreate(
            ['registration_number' => 'KAN-123AA'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'make' => 'MAN',
                'model' => 'TGS',
                'status' => 'active',
            ]
        );

        $term = FinancingTerm::updateOrCreate(
            ['truck_id' => $truck->id],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'purchase_price' => 65000000,
                'down_payment' => 10000000,
                'interest_rate_annual' => 22.5,
                'tenor_months' => 48,
                'fees' => 1250000,
                'insurance_monthly' => 350000,
                'maintenance_reserve_monthly' => 400000,
                'tyre_reserve_monthly' => 250000,
                'target_km_per_month' => 3000,
                'billing_days_per_month' => 30,
                'start_date' => now()->startOfMonth()->toDateString(),
            ]
        );

        $lease = app(LeaseScheduleService::class)->generate($term);
        LeaseRentalSchedule::where('truck_id', $truck->id)->delete();
        foreach ($lease as $row) {
            LeaseRentalSchedule::create($row + ['group_id' => $ops->current_group_id, 'company_id' => $ops->current_company_id, 'truck_id' => $truck->id]);
        }

        $pricing = app(PricingProfileService::class)->compute($term, $lease[0]['installment_amount']);
        TruckPricingProfile::updateOrCreate(['truck_id' => $truck->id], $pricing + ['group_id' => $ops->current_group_id, 'company_id' => $ops->current_company_id]);

        TruckAvailabilityWindow::updateOrCreate([
            'truck_id' => $truck->id,
            'window_start' => now()->startOfDay(),
            'window_end' => now()->addDays(2)->endOfDay(),
        ], [
            'group_id' => $ops->current_group_id,
            'company_id' => $ops->current_company_id,
            'window_type' => 'held',
            'reason' => 'Agbara to Kano assignment',
        ]);
    }
}
