<?php

namespace Database\Seeders;

use App\Models\Geofence;
use App\Models\TrackerDevice;
use App\Models\TrackerProvider;
use App\Models\Truck;
use App\Models\User;
use App\Services\Tracking\TrackerIngestionService;
use Illuminate\Database\Seeder;

class ModuleFourTrackingSeeder extends Seeder
{
    public function run(): void
    {
        $ops = User::where('email', 'ops@cln.test')->first();
        if (! $ops || ! $ops->current_company_id) {
            return;
        }

        $provider = TrackerProvider::updateOrCreate(
            ['slug' => 'generic-webhook-provider'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'name' => 'Generic Webhook Provider',
                'type' => 'generic_webhook',
                'is_active' => true,
            ]
        );

        $truck = Truck::first();

        $device = TrackerDevice::updateOrCreate(
            ['device_uid' => 'IMEI-000111222333'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'tracker_provider_id' => $provider->id,
                'truck_id' => $truck?->id,
                'name' => 'Kano Truck Tracker',
                'is_active' => true,
            ]
        );

        Geofence::updateOrCreate(
            ['name' => 'Agbara Premises'],
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'geofence_type' => 'premises',
                'center_latitude' => 6.5333000,
                'center_longitude' => 3.2500000,
                'radius_meters' => 500,
                'is_active' => true,
            ]
        );

        app(TrackerIngestionService::class)->ingest($device, [
            'latitude' => 6.5333000,
            'longitude' => 3.2500000,
            'speed_kph' => 0,
            'recorded_at' => now()->subMinutes(10),
        ]);

        app(TrackerIngestionService::class)->ingest($device, [
            'latitude' => 6.7000000,
            'longitude' => 3.5000000,
            'speed_kph' => 60,
            'recorded_at' => now()->subMinutes(2),
        ]);
    }
}
