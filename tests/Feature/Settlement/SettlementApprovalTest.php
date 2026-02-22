<?php

namespace Tests\Feature\Settlement;

use App\Models\SettlementStatement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettlementApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_statement_can_be_approved_with_audit_record(): void
    {
        $this->seed();
        $user = User::where('email', 'ops@cln.test')->firstOrFail();
        $statement = SettlementStatement::firstOrFail();

        $this->actingAs($user)->post(route('settlements.statements.approve', $statement), [
            'decision' => 'approved',
            'comment' => 'Checked and approved',
        ])->assertRedirect();

        $this->assertDatabaseHas('settlement_approvals', [
            'settlement_statement_id' => $statement->id,
            'decision' => 'approved',
        ]);
        $this->assertDatabaseHas('settlement_statements', [
            'id' => $statement->id,
            'status' => 'approved',
        ]);
    }
}
