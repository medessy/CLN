<?php

namespace App\Services\Tracking;

use App\Models\LocationPing;
use App\Models\TrackerDevice;

class TrackerIngestionService
{
    public function ingest(TrackerDevice $device, array $payload): LocationPing
    {
        $ping = LocationPing::create([
            'group_id' => $device->group_id,
            'company_id' => $device->company_id,
            'tracker_device_id' => $device->id,
            'latitude' => $payload['latitude'],
            'longitude' => $payload['longitude'],
            'speed_kph' => $payload['speed_kph'] ?? null,
            'heading_deg' => $payload['heading_deg'] ?? null,
            'recorded_at' => $payload['recorded_at'] ?? now(),
            'raw_payload' => $payload,
        ]);

        app(GeofenceService::class)->processPing($device, $ping);

        return $ping;
    }
}
