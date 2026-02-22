# Module 5 — Pricing + Settlement Engine + Statements + Approvals + Audit Trail

## What this module delivers
- Settlement run processing by period (weekly/monthly).
- Fixed cost allocation:
  - Based on held windows (`truck_availability_windows` with `held` type), using `ceil(hours/24)` billable day logic.
  - If no usage in period for a truck, fixed cost is shared equally among active group companies.
- Variable cost allocation:
  - Trip leg km × `variable_rate_per_km` from truck pricing profile.
  - Charged to `trip_legs.paying_company_id`.
- Statement output per billing company with line items by truck/trip.
- Adjustment workflow and approval/rejection with approval trail.

## Migrations
- `create_settlement_runs_table`
- `create_settlement_statements_table`
- `create_settlement_line_items_table`
- `create_settlement_adjustments_table`
- `create_settlement_approvals_table`

## Services
- `SettlementEngineService`

## UI routes
- `/settlements`
- `/settlements/runs/{run}`
- `/settlements/statements/{statement}`

## Seeder
- `ModuleFiveSettlementSeeder` generates a demo run for current month.

## Deployment delta
- `php artisan migrate --force`
- `php artisan db:seed --force`
