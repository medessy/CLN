<?php

namespace Tests\Unit\Settlement;

use App\Models\SettlementRun;
use App\Models\User;
use App\Services\Settlement\SettlementEngineService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettlementEngineServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_engine_computes_non_zero_totals_for_seeded_data(): void
    {
        $this->seed();
        $user = User::where('email', 'ops@cln.test')->firstOrFail();

        $run = SettlementRun::create([
            'group_id' => $user->current_group_id,
            'company_id' => $user->current_company_id,
            'period_type' => 'monthly',
            'period_start' => now()->startOfMonth()->toDateString(),
            'period_end' => now()->endOfMonth()->toDateString(),
            'status' => 'processing',
            'created_by' => $user->id,
        ]);

        app(SettlementEngineService::class)->generate($run);

        $this->assertTrue($run->fresh()->statements()->sum('grand_total') > 0);
    }
}
