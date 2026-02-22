<?php

namespace Tests\Unit\Tracking;

use App\Models\Geofence;
use App\Models\TrackerDevice;
use App\Services\Tracking\TrackerIngestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeofenceServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_arrive_and_leave_events_are_created(): void
    {
        $this->seed();
        $device = TrackerDevice::firstOrFail();
        $geofence = Geofence::firstOrFail();

        app(TrackerIngestionService::class)->ingest($device, [
            'latitude' => $geofence->center_latitude,
            'longitude' => $geofence->center_longitude,
            'recorded_at' => now()->subMinute(),
        ]);

        app(TrackerIngestionService::class)->ingest($device, [
            'latitude' => $geofence->center_latitude + 0.5,
            'longitude' => $geofence->center_longitude + 0.5,
            'recorded_at' => now(),
        ]);

        $this->assertDatabaseHas('geofence_events', ['event_type' => 'ARRIVED_AT_PREMISES']);
        $this->assertDatabaseHas('geofence_events', ['event_type' => 'LEFT_PREMISES']);
    }
}
