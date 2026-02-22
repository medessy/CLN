<?php

namespace Tests\Feature\Operations;

use App\Models\Booking;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ops_user_can_create_request_then_quote_then_booking_then_trip(): void
    {
        $this->seed();
        $user = User::where('email', 'ops@cln.test')->firstOrFail();

        $this->actingAs($user)->post(route('operations.requests.store'), [
            'title' => 'Lagos to Kano Haul',
            'origin' => 'Lagos',
            'destination' => 'Kano',
            'estimated_km' => 1000,
            'requested_pickup_date' => '2026-03-01',
            'notes' => 'Urgent cargo',
        ])->assertRedirect();

        $request = \App\Models\LogisticsRequest::where('title', 'Lagos to Kano Haul')->firstOrFail();

        $this->actingAs($user)->post(route('operations.requests.quotes.store', $request), [
            'quoted_amount' => 2500000,
        ])->assertRedirect();

        $this->actingAs($user)->post(route('operations.requests.booking.store', $request))->assertRedirect();
        $booking = Booking::where('logistics_request_id', $request->id)->latest()->firstOrFail();

        $this->actingAs($user)->post(route('operations.trips.store', $booking), [
            'truck_id' => null,
            'origin' => 'Lagos',
            'destination' => 'Kano',
            'distance_km' => 1000,
        ])->assertRedirect();

        $trip = Trip::where('booking_id', $booking->id)->firstOrFail();
        $this->assertSame('dispatch', $trip->status);
    }
}
