# Module 4 — Tracker Integration + Geofences + Map-ready Tracking UI

## What this module delivers
- Tracker providers and devices linked to trucks.
- Generic webhook ingestion endpoint (`POST /api/trackers/{device}/ping`).
- Manual update provider flow via UI for ops users.
- Geofence model for company premises and auto event generation:
  - `ARRIVED_AT_PREMISES`
  - `LEFT_PREMISES`
- Tracking dashboard listing providers/devices/pings/events.

## Migrations
- `create_tracker_providers_table`
- `create_tracker_devices_table`
- `create_location_pings_table`
- `create_geofences_table`
- `create_geofence_events_table`

## Services
- `TrackerIngestionService`
- `GeofenceService` (distance/radius check + enter/exit event creation)

## Routes
- Web:
  - `/tracking`
  - `/tracking/providers`
  - `/tracking/devices`
  - `/tracking/geofences`
  - `/tracking/manual-ping`
- API:
  - `POST /api/trackers/{device}/ping`

## Seeder
- `ModuleFourTrackingSeeder` creates provider/device/premises geofence and demo pings.

## Deployment delta
- `php artisan migrate --force`
- `php artisan db:seed --force`
