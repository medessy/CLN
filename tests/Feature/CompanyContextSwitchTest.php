<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanyMembership;
use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyContextSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_switch_between_assigned_companies(): void
    {
        $this->seed();

        $user = User::where('email', 'ops@cln.test')->firstOrFail();
        $targetMembership = CompanyMembership::where('user_id', $user->id)
            ->whereHas('company', fn ($q) => $q->where('code', 'CNL-B'))
            ->firstOrFail();

        $this->actingAs($user)
            ->post(route('company-context.switch'), ['company_id' => $targetMembership->company_id])
            ->assertRedirect(route('dashboard'));

        $user->refresh();

        $this->assertSame($targetMembership->company_id, $user->current_company_id);
        $this->assertSame($targetMembership->group_id, $user->current_group_id);
    }

    public function test_dashboard_redirects_user_without_company_context(): void
    {
        $group = Group::create(['name' => 'Test Group', 'slug' => 'test-group']);
        $company = Company::create([
            'group_id' => $group->id,
            'name' => 'Test Co',
            'code' => 'TST',
            'slug' => 'test-co',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'current_group_id' => null,
            'current_company_id' => null,
            'is_platform_super_admin' => false,
        ]);

        CompanyMembership::create([
            'group_id' => $group->id,
            'company_id' => $company->id,
            'user_id' => $user->id,
            'status' => 'active',
            'is_default' => true,
            'joined_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('company-context.select'));
    }
}
