# Module 3 — Requests, Bookings, Trips, Status Workflow, Manual Check-in/out

## What this module delivers
- Logistics request to quote to booking to trip lifecycle foundation.
- Workflow statuses and transitions for trips.
- Trip legs with per-leg paying company attribution.
- Manual check-in/check-out and premises events.
- Status history audit records for trip transitions.

## Migrations
- `create_logistics_requests_table`
- `create_quotes_table`
- `create_bookings_table`
- `create_trips_table`
- `create_trip_legs_table`
- `create_check_in_out_events_table`
- `create_status_histories_table`

## Services
- `TripWorkflowService` with guarded transitions and `StatusHistory` logging.

## UI + routes
- `/operations/requests`
- `/operations/requests/create`
- `/operations/requests/{requestModel}`
- `/operations/trips`
- `/operations/bookings/{booking}/trip/create`
- `/operations/trips/{trip}`

## Seeder
- `ModuleThreeOperationsSeeder` with demo request, quote, booking, trip leg, and check event.

## Deployment delta
- `php artisan migrate --force`
- `php artisan db:seed --force`
