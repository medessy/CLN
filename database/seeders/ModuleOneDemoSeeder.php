<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyMembership;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class ModuleOneDemoSeeder extends Seeder
{
    public function run(): void
    {
        $group = Group::updateOrCreate(['slug' => 'north-west-consortium'], [
            'name' => 'North West Consortium',
            'description' => 'Shared fleet collaboration group',
        ]);

        $a = Company::updateOrCreate(['code' => 'CNL-A'], [
            'group_id' => $group->id,
            'name' => 'Company A Logistics',
            'slug' => 'company-a-logistics',
            'email' => 'dispatch@companya.test',
            'is_active' => true,
        ]);

        $b = Company::updateOrCreate(['code' => 'CNL-B'], [
            'group_id' => $group->id,
            'name' => 'Company B Distribution',
            'slug' => 'company-b-distribution',
            'email' => 'ops@companyb.test',
            'is_active' => true,
        ]);

        $superAdmin = User::where('email', 'superadmin@cln.test')->first();
        $ops = User::where('email', 'ops@cln.test')->first();

        if ($superAdmin) {
            $superAdmin->forceFill([
                'is_platform_super_admin' => true,
                'current_group_id' => $group->id,
                'current_company_id' => $a->id,
            ])->save();
            $superAdmin->syncRoles(['super-admin']);

            CompanyMembership::updateOrCreate(
                ['user_id' => $superAdmin->id, 'company_id' => $a->id],
                ['group_id' => $group->id, 'status' => 'active', 'is_default' => true, 'joined_at' => now()]
            );
        }

        if ($ops) {
            $ops->forceFill([
                'current_group_id' => $group->id,
                'current_company_id' => $a->id,
                'is_platform_super_admin' => false,
            ])->save();
            $ops->syncRoles(['ops']);

            foreach ([$a, $b] as $index => $company) {
                CompanyMembership::updateOrCreate(
                    ['user_id' => $ops->id, 'company_id' => $company->id],
                    ['group_id' => $group->id, 'status' => 'active', 'is_default' => $index === 0, 'joined_at' => now()]
                );
            }
        }
    }
}
