<?php

namespace Tests\Feature\Settlement;

use App\Models\SettlementRun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettlementGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_settlement_run_generates_statements_and_line_items(): void
    {
        $this->seed();
        $user = User::where('email', 'ops@cln.test')->firstOrFail();

        $this->actingAs($user)->post(route('settlements.runs.store'), [
            'period_type' => 'monthly',
            'period_start' => now()->startOfMonth()->toDateString(),
            'period_end' => now()->endOfMonth()->toDateString(),
        ])->assertRedirect();

        $run = SettlementRun::latest()->firstOrFail();
        $this->assertDatabaseHas('settlement_runs', ['id' => $run->id, 'status' => 'generated']);
        $this->assertCount(2, $run->statements);
        $this->assertTrue($run->statements()->first()->lineItems()->count() > 0);
    }
}
