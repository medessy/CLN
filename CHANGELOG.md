# Changelog

## v2.9.0
- Completed deployment hardening and validation pass with `/api/health.php` readiness endpoint.
- Improved form/input validation across registration, admin user creation, shipment creation, and payment recording.
- Expanded deployment guide with post-go-live verification checklist.

## v2.8.0
- Completed document/invoice export depth: secure document download endpoint with access checks.
- Added print-friendly invoice page for browser print/PDF output.
- Added finance CSV exports for invoice aging and payment history, and wired export links in finance screens.

## v2.7.0
- Completed notification/export depth: notification filtering/search, bulk mark-selected action, and CSV export.
- Added generic report export endpoint for trips, driver KPI, and settlement CSV downloads.
- Added export links in reports and settlement views.

## v2.6.0
- Completed tracker/KPI depth module: speed-violation alerting from tracker pings and offline on-trip notification generation.
- Added driver KPI leaderboard report and expanded reports dashboard with on-time/speed/backhaul KPI cards.
- Expanded operations dashboard with offline-on-trip and speed-violation monitoring cards.

## v2.5.0
- Completed finance depth module with invoice detail transparency page (T-km share breakdown + payment history).
- Added settlement ledger view grouped by month/company with invoice and T-km reconciliation summary.
- Added billing run preview/approval/issue workflow with `billing_runs` and `billing_run_lines`.

## v2.4.0
- Completed trip lifecycle module with trip detail timeline, QR payload links, geofence-based pickup/delivery check-ins, and check-in audit records.
- Added digital POD workflow with OTP generation/verification and POD document uploads that mark trip completion.
- Extended schema with route geo coordinates, trip QR token, `trip_checkins`, and `pod_otps` tables.

## v2.3.0
- Completed authentication hardening module: login attempt lockout (5 failures / 15 minutes), forgot password token flow, reset password flow, and public company registration with pending approval.
- Added auth support tables: `login_attempts` and `password_resets`.
- Updated landing/login pages with registration and password reset links.

## v2.2.0
- Implemented Super Admin panel modules for company approval/suspension, cross-company user management, and audit log filtering.
- Added audit log infrastructure (`audit_logs` table + helper function) and action tracking for admin company/user operations.
- Added role-aware admin navigation links for super admins.

## v2.1.0
- Expanded implementation beyond scaffold into functional modules: company portal, fleet/driver management, documents, notifications, reports, driver portal, and vehicle pricing.
- Upgraded trip flow to create trips with shipment assignment and backhaul efficiency calculation.
- Added invoice generation from trip T-km allocations and payment recording.
- Expanded database schema with trip_shipments, payments, documents, notifications, and vehicle_lease_schedules.

## v2.0.0
- Rebuilt CLN as plain PHP 8 + MySQL application.
- Added authentication, dashboard, shipment management, load matching, trips, finance, tracker map, and admin settings.
- Added tracker webhook endpoint and cron scripts for billing and monitoring.
- Added secure defaults: CSRF protection, prepared statements, output escaping, and upload restrictions.
