# Module 2 — Fleet + Financing Terms + Lease Schedule + Availability

## What this module delivers
- Fleet truck management with tenancy scoping.
- Truck financing terms capture and amortized lease schedule generation.
- Auto pricing profile derivation per truck:
  - `fixed_monthly_cost`
  - `variable_monthly_cost`
  - `variable_rate_per_km`
  - `fixed_daily_rate`
- Availability windows for truck holding/maintenance/offline states.

## Migrations
- `create_trucks_table`
- `create_truck_ownerships_table`
- `create_truck_documents_table`
- `create_truck_availability_windows_table`
- `create_financing_terms_table`
- `create_lease_rental_schedules_table`
- `create_truck_pricing_profiles_table`

## Services
- `LeaseScheduleService`: amortization schedule generation.
- `PricingProfileService`: fixed/variable rate calculations.

## UI and routes
- `/fleet/trucks`
- `/fleet/trucks/create`
- `/fleet/trucks/{truck}`
- `/fleet/trucks/{truck}/availability`

## Seeder
- `ModuleTwoFleetSeeder` creates one demo truck, financing terms, full lease schedule, pricing profile, and availability window.

## Deployment delta
- `php artisan migrate --force`
- `php artisan db:seed --force`
