<?php

namespace App\Services\Tracking;

use App\Models\Geofence;
use App\Models\GeofenceEvent;
use App\Models\LocationPing;
use App\Models\TrackerDevice;

class GeofenceService
{
    public function processPing(TrackerDevice $device, LocationPing $ping): void
    {
        $geofences = Geofence::query()
            ->where('is_active', true)
            ->where('geofence_type', 'premises')
            ->get();

        foreach ($geofences as $geofence) {
            $inside = $this->isInside(
                (float) $ping->latitude,
                (float) $ping->longitude,
                (float) $geofence->center_latitude,
                (float) $geofence->center_longitude,
                (int) $geofence->radius_meters
            );

            $lastEvent = GeofenceEvent::query()
                ->where('tracker_device_id', $device->id)
                ->where('geofence_id', $geofence->id)
                ->latest('event_at')
                ->first();

            if ($inside && (! $lastEvent || $lastEvent->event_type === 'LEFT_PREMISES')) {
                $this->createEvent($device, $geofence, $ping, 'ARRIVED_AT_PREMISES');
            }

            if (! $inside && $lastEvent && $lastEvent->event_type === 'ARRIVED_AT_PREMISES') {
                $this->createEvent($device, $geofence, $ping, 'LEFT_PREMISES');
            }
        }
    }

    private function createEvent(TrackerDevice $device, Geofence $geofence, LocationPing $ping, string $eventType): void
    {
        GeofenceEvent::create([
            'group_id' => $device->group_id,
            'company_id' => $device->company_id,
            'tracker_device_id' => $device->id,
            'geofence_id' => $geofence->id,
            'location_ping_id' => $ping->id,
            'event_type' => $eventType,
            'event_at' => $ping->recorded_at,
        ]);
    }

    private function isInside(float $lat, float $lng, float $centerLat, float $centerLng, int $radiusMeters): bool
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($centerLat - $lat);
        $dLng = deg2rad($centerLng - $lng);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat)) * cos(deg2rad($centerLat)) * sin($dLng / 2) ** 2;
        $distance = 2 * $earthRadius * asin(min(1, sqrt($a)));

        return $distance <= $radiusMeters;
    }
}
