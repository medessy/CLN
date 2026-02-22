# Collaborative Logistics Network (CLN) — Module 0 Blueprint

## What this module delivers
- Canonical target architecture for GoDaddy cPanel compatible deployment (PHP-FPM + MySQL, no always-on Node runtime).
- Complete domain schema blueprint for modules 1–7 with table ownership and critical indexes.
- Application route map and UI map that define feature boundaries and navigation.
- RBAC/permissions matrix for platform admins, group admins, company admins, finance, ops, and drivers.
- Config defaults for billing/tax/settlement assumptions in `config/cln.php`.

## System architecture
- **Backend**: Laravel 12, PHP 8.2+, MySQL 8.x.
- **Frontend**: Blade + TailwindCSS + Livewire (incremental rollout from Module 1).
- **Auth**: Laravel Breeze (Module 1).
- **RBAC**: Spatie Laravel Permission (Module 1).
- **Processing**:
  - HTTP request lifecycle for CRUD/workflows.
  - Database queue driver for settlement generation, invoice rendering, and webhook processing.
  - Scheduler via cPanel cron (`php artisan schedule:run` every minute).
- **Storage**:
  - MySQL for transactional data.
  - Local/public disk for generated PDFs and uploads (documents, credentials).

## Data model blueprint (planned migrations by module)

### Module 1 (Identity + tenancy)
- `groups`
- `companies` (belongs to group)
- `company_memberships` (user/company pivot + status + default role)
- `model_has_roles`, `roles`, `permissions` (Spatie)
- `audit_logs` (generic immutable financial/security events)

### Module 2 (Fleet + pricing baseline)
- `trucks`
- `truck_ownerships`
- `truck_documents`
- `truck_availability_windows`
- `financing_terms`
- `lease_rental_schedules`
- `truck_pricing_profiles`

### Module 3 (Operations)
- `logistics_requests`
- `quotes`
- `bookings`
- `trips`
- `trip_legs`
- `check_in_out_events`
- `status_histories`

### Module 4 (Tracking)
- `tracker_providers`
- `tracker_devices`
- `location_pings`
- `geofences`
- `geofence_events`

### Module 5 (Settlement)
- `settlement_runs`
- `settlement_statements`
- `settlement_line_items`
- `settlement_adjustments`
- `settlement_approvals`

### Module 6 (Invoicing + taxes + payments)
- `tax_rules`
- `tax_computations`
- `invoices`
- `invoice_lines`
- `withholding_receipts`
- `payments`
- `payment_allocations`

### Module 7 (Drivers + KPI)
- `drivers`
- `driver_credentials`
- `background_check_statuses`
- `driver_assignments`
- `kpis`
- `kpi_results`

## Multi-tenancy scoping strategy
- Every business table includes `group_id` and `company_id` where applicable.
- Request context stores `current_company_id` and `current_group_id` in session.
- Global query scope trait (`BelongsToCompanyScope`) applied in Module 1.
- Super-admin can bypass scopes using policy gate.

## Route map (high-level)
- `/dashboard`
- `/company/switch`
- `/fleet/*`
- `/requests/*`, `/bookings/*`, `/trips/*`
- `/trackers/*`, `/geofences/*`
- `/settlements/*`
- `/invoices/*`, `/payments/*`, `/tax-rules/*`
- `/drivers/*`, `/kpis/*`
- `/reports/*`

## UI map
- **Global shell**: top nav (company switcher, notifications), left sidebar modules.
- **Dashboards**:
  - Platform summary (super-admin)
  - Company operations dashboard
  - Finance dashboard (settlement aging, invoice aging)
  - Driver portal dashboard
- **Core screens**:
  - Fleet register + truck detail tabs (pricing, docs, availability)
  - Trip board with status columns
  - Map view (device pings + geofence markers)
  - Settlement statement review + approval timeline
  - Invoice print preview + payment reconciliation table

## Permissions matrix (initial draft)
| Capability | Super Admin | Group Admin | Company Admin | Ops | Finance | Driver |
|---|---|---|---|---|---|---|
| Manage groups/companies | ✅ | ✅ (own group) | ❌ | ❌ | ❌ | ❌ |
| Manage memberships/roles | ✅ | ✅ | ✅ (own company) | ❌ | ❌ | ❌ |
| Create/edit trucks | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Manage financing and pricing profile | ✅ | ✅ | ✅ | ❌ | ✅ (read) | ❌ |
| Create requests/bookings/trips | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Manual check-in/out updates | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Tracker provider/device admin | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Run settlements | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Approve settlements | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Generate invoices/payments | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Upload/view driver credentials | ✅ | ✅ | ✅ | ✅ | ❌ | ✅ (self) |
| View KPI results | ✅ | ✅ | ✅ | ✅ | ❌ | ✅ (self) |

## Deployment notes (GoDaddy cPanel)
1. Build assets once locally/CI (`npm ci && npm run build`).
2. Upload project files with prebuilt `public/build` assets.
3. Point domain document root to `/public`.
4. Configure `.env` for MySQL + `QUEUE_CONNECTION=database` + `CACHE_STORE=database`.
5. Run `php artisan migrate --force`.
6. Set cron: `* * * * * php /home/<cpanel-user>/path/artisan schedule:run >> /dev/null 2>&1`.

## Extension points already prepared
- `config/cln.php` contains configurable settlement/tax constants.
- Blueprint page route `/module-0/blueprint` shows delivery sequence and core assumptions.
