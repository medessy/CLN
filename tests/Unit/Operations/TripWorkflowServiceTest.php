<?php

namespace Tests\Unit\Operations;

use App\Models\Trip;
use App\Models\User;
use App\Services\Operations\TripWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TripWorkflowServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_transitions_trip_and_logs_status_history(): void
    {
        $this->seed();
        $trip = Trip::firstOrFail();
        $user = User::where('email', 'ops@cln.test')->firstOrFail();

        $trip->update(['status' => 'dispatch']);
        app(TripWorkflowService::class)->transition($trip, 'in_transit', $user->id);

        $this->assertDatabaseHas('trips', ['id' => $trip->id, 'status' => 'in_transit']);
        $this->assertDatabaseHas('status_histories', ['entity_type' => Trip::class, 'entity_id' => $trip->id, 'to_status' => 'in_transit']);
    }
}
