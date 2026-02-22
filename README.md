# Collaborative Logistics Network (CLN)

Module-by-module Laravel MVP for multi-company asset sharing, logistics execution, and settlement/invoicing.

## Implemented modules
- Module 0: Architecture blueprint (`docs/module-0/architecture-blueprint.md`)
- Module 1: Auth + company switching + RBAC + privacy scoping (`docs/module-1/module-1-auth-tenancy-rbac.md`)
- Module 2: Fleet + financing + lease schedule + availability + pricing (`docs/module-2/module-2-fleet-financing-pricing.md`)
- Module 3: Requests + booking + trips + status workflow + manual check-in/out (`docs/module-3/module-3-requests-bookings-trips-workflow.md`)
- Module 4: Tracker integration + geofences + manual updates (`docs/module-4/module-4-tracker-integration-geofences.md`)
- Module 5: Settlement engine + statements + approvals (`docs/module-5/module-5-pricing-settlement-statements-approvals.md`)

## Local run
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

## Demo credentials
- `superadmin@cln.test` / `password`
- `ops@cln.test` / `password`

## GoDaddy cPanel deployment notes
1. Ensure PHP 8.2+ is selected in cPanel.
2. Upload project files with built frontend assets (`public/build`) and dependencies.
3. Point document root to `public/`.
4. Configure `.env` for MySQL and DB queue/cache:
   - `QUEUE_CONNECTION=database`
   - `CACHE_STORE=database`
5. Run:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```
6. Add cron:
   ```
   * * * * * php /home/<cpanel-user>/<app-path>/artisan schedule:run >> /dev/null 2>&1
   ```
