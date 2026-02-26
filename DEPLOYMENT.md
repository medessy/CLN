# CLN v2 Deployment (GoDaddy cPanel)

1. Create a MySQL database in cPanel.
2. Import SQL files in this order:
   - `database/schema.sql`
   - `database/seed_settings.sql`
   - `database/seed_routes.sql`
   - `database/seed_demo.sql`
3. Upload project files to `public_html/`.
4. Configure environment variables in cPanel for DB credentials:
   - `CLN_DB_HOST`, `CLN_DB_NAME`, `CLN_DB_USER`, `CLN_DB_PASS`
5. Confirm `.htaccess` and `php.ini` are present in app root.
6. Add cron jobs:
   - `0 1 1,16 * * php /home/<cpanel-user>/public_html/cron/billing_run.php`
   - `30 8 * * * php /home/<cpanel-user>/public_html/cron/mark_overdue.php`
   - `*/10 * * * * php /home/<cpanel-user>/public_html/cron/tracker_offline.php`
7. Login using demo admin credentials and change password immediately.

## Build a downloadable package
- From the project root run: `zip -r CLN-deploy.zip . -x '*.git*'`
- The resulting archive `CLN-deploy.zip` is the uploadable package for cPanel or direct file sharing.

## Post-deployment validation checklist
- Open `/api/health.php` and confirm `"ok": true`.
- Login via `/login.php` as admin and verify dashboard widgets load.
- Create one shipment, one trip, and one billing preview run.
- Test one document upload and download round-trip.
- Trigger one tracker ping to `/api/tracker/ping.php` and confirm vehicle last ping updates in tracker module.
