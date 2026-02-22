<?php

namespace Tests\Feature\Tracking;

use App\Models\TrackerDevice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackerWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_generic_webhook_creates_location_ping(): void
    {
        $this->seed();
        $device = TrackerDevice::firstOrFail();

        $this->postJson(route('api.trackers.ping', $device), [
            'latitude' => 6.5,
            'longitude' => 3.2,
            'recorded_at' => now()->toISOString(),
        ])->assertOk();

        $this->assertDatabaseHas('location_pings', [
            'tracker_device_id' => $device->id,
            'latitude' => 6.5,
            'longitude' => 3.2,
        ]);
    }
}
