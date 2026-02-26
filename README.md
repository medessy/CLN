# CLN Platform v2 (Simple PHP Edition)

A deployable, no-framework PHP 8 + MySQL web application for collaborative logistics operations.

## Current Functional Modules
- Authentication hardening (lockout, forgot/reset password, company self-registration with pending approval)
- Operations dashboard
- Shipment request management
- Load matching score engine
- Trip lifecycle + QR check-in + POD workflow (trip detail, geofence check-ins, OTP-gated POD upload)
- Fleet & driver management (vehicle/driver registry)
- Finance depth (invoice detail T-km transparency, settlement ledger, billing run preview/approval/issue)
- Company portal (profile + company users)
- Document/invoice export depth (secure download endpoint, print-friendly invoice, finance CSV exports)
- Document management (secure upload metadata)
- Notification/export depth (filtering, mark-selected, CSV export)
- Notifications centre (inbox + broadcasts)
- Driver portal (trip status updates)
- Tracker/KPI depth (speed violation alerts, offline on-trip alerts, driver KPI leaderboard)
- Tracker map + tracker webhook endpoint
- Pricing module (vehicle lease schedule inputs + derived fixed/km)
- Reports & analytics (KPI summary + trend chart)
- Super Admin panel (company lifecycle, user management, audit logs)

## Demo Login
- Email: `admin@medessy.local`
- Password: `password123`

## Deployment
Use `DEPLOYMENT.md` for cPanel/GoDaddy steps.

## Deployment hardening
- Health endpoint: `/api/health.php`
- Post-deploy checklist included in `DEPLOYMENT.md`
- Additional input validation on registration/admin user creation/payments/shipments

## QA quick checks
- Run a PHP syntax sweep before packaging:
  - `for f in $(rg --files -g '*.php'); do php -l "$f" || exit 1; done`
- Verify application health endpoint after deployment:
  - `curl -fsS https://<your-domain>/api/health.php`

## Packaging for shared hosting
- Create a deployment archive from the repository root:
  - `zip -r CLN-deploy.zip . -x '*.git*'`
- Upload `CLN-deploy.zip` through cPanel File Manager, then extract into your target document root.
