<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\CheckInOutEvent;
use App\Models\LogisticsRequest;
use App\Models\Quote;
use App\Models\Trip;
use App\Models\TripLeg;
use App\Models\User;
use App\Services\Operations\TripWorkflowService;
use Illuminate\Database\Seeder;

class ModuleThreeOperationsSeeder extends Seeder
{
    public function run(): void
    {
        $ops = User::where('email', 'ops@cln.test')->first();
        if (! $ops || ! $ops->current_company_id) {
            return;
        }

        $request = LogisticsRequest::updateOrCreate(
            ['request_no' => 'LR-DEMO-001'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'title' => 'Agbara to Kano full truck load',
                'origin' => 'Agbara',
                'destination' => 'Kano',
                'estimated_km' => 1040,
                'requested_pickup_date' => now()->toDateString(),
                'status' => 'dispatch',
                'created_by' => $ops->id,
            ]
        );

        $quote = Quote::updateOrCreate(
            ['logistics_request_id' => $request->id],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'quoted_amount' => 3800000,
                'currency' => 'NGN',
                'status' => 'approved',
                'created_by' => $ops->id,
            ]
        );

        $booking = Booking::updateOrCreate(
            ['booking_no' => 'BK-DEMO-001'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'logistics_request_id' => $request->id,
                'quote_id' => $quote->id,
                'status' => 'trip_created',
                'created_by' => $ops->id,
            ]
        );

        $trip = Trip::updateOrCreate(
            ['trip_no' => 'TR-DEMO-001'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'booking_id' => $booking->id,
                'status' => 'dispatch',
            ]
        );

        TripLeg::updateOrCreate(
            ['trip_id' => $trip->id, 'sequence_no' => 1],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'paying_company_id' => $ops->current_company_id,
                'origin' => 'Agbara',
                'destination' => 'Kano',
                'distance_km' => 1040,
            ]
        );

        CheckInOutEvent::updateOrCreate(
            ['trip_id' => $trip->id, 'event_type' => 'CHECK_IN'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'location' => 'Agbara Depot',
                'event_at' => now()->subHours(5),
                'created_by' => $ops->id,
            ]
        );

        if ($trip->fresh()->status === 'dispatch') {
            app(TripWorkflowService::class)->transition($trip->fresh(), 'in_transit', $ops->id, 'Dispatch completed');
        }
    }
}
