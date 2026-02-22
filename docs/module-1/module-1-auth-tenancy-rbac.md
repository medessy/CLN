# Module 1 — Auth + Company Switching + RBAC + Privacy Scoping

## What this module delivers
- Laravel Breeze authentication (login/register/profile/email verification).
- Multi-company tenancy core tables: `groups`, `companies`, `company_memberships`, `audit_logs`.
- User context switching between assigned companies.
- Role/permission scaffolding using Spatie Permission.
- Company context middleware for strict scoped access (except platform super-admin).

## Database migrations
- `create_permission_tables`
- `create_groups_table`
- `create_companies_table`
- `create_company_memberships_table` (also adds `current_group_id`, `current_company_id`, `is_platform_super_admin` to `users`)
- `create_audit_logs_table`

## Main implementation
- Models: `Group`, `Company`, `CompanyMembership`, `AuditLog` + enhanced `User` model.
- Tenancy concern: `BelongsToCompanyScope` for auto company scoping + default assignment on create.
- Middleware: `EnsureCompanyContext`.
- Controller/routes/views:
  - `CompanyContextController`
  - `/company-context` (GET select + POST switch)
  - Nav integration with "Switch Company"

## Seeded demo data
- Roles + permissions matrix seeds.
- Group + two companies.
- Demo users tied to memberships:
  - `superadmin@cln.test` (`super-admin`)
  - `ops@cln.test` (`ops`) with access to two companies.

## GoDaddy deployment delta (Module 1)
1. Run migrations: `php artisan migrate --force`
2. Seed baseline auth/tenancy data: `php artisan db:seed --force`
3. Ensure DB-backed queues/cache configured in `.env` for shared hosting constraints.
