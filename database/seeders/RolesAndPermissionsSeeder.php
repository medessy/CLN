<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'groups.manage',
            'companies.manage',
            'memberships.manage',
            'fleet.manage',
            'trips.manage',
            'settlements.manage',
            'settlements.approve',
            'invoices.manage',
            'drivers.manage',
            'drivers.self.manage',
            'kpis.view.self',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $map = [
            'super-admin' => $permissions,
            'group-admin' => ['groups.manage', 'companies.manage', 'memberships.manage', 'fleet.manage', 'trips.manage', 'settlements.manage', 'settlements.approve', 'invoices.manage', 'drivers.manage'],
            'company-admin' => ['companies.manage', 'memberships.manage', 'fleet.manage', 'trips.manage', 'settlements.manage', 'settlements.approve', 'invoices.manage', 'drivers.manage'],
            'ops' => ['fleet.manage', 'trips.manage'],
            'finance' => ['settlements.manage', 'settlements.approve', 'invoices.manage'],
            'driver' => ['drivers.self.manage', 'kpis.view.self'],
        ];

        foreach ($map as $role => $rolePermissions) {
            $model = Role::findOrCreate($role, 'web');
            $permissionModels = Permission::query()->whereIn('name', $rolePermissions)->where('guard_name', 'web')->get();
            $model->syncPermissions($permissionModels);
        }
    }
}
