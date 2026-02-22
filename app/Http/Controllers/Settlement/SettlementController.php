<?php

namespace App\Http\Controllers\Settlement;

use App\Http\Controllers\Controller;
use App\Models\SettlementAdjustment;
use App\Models\SettlementApproval;
use App\Models\SettlementRun;
use App\Models\SettlementStatement;
use App\Services\Settlement\SettlementEngineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(): View
    {
        return view('settlements.index', [
            'runs' => SettlementRun::latest()->paginate(20),
        ]);
    }

    public function createRun(Request $request, SettlementEngineService $engine): RedirectResponse
    {
        $data = $request->validate([
            'period_type' => ['required', 'in:weekly,monthly'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
        ]);

        $run = SettlementRun::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'period_type' => $data['period_type'],
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],
            'status' => 'processing',
            'created_by' => $request->user()->id,
        ]);

        $engine->generate($run);

        return redirect()->route('settlements.runs.show', $run);
    }

    public function showRun(SettlementRun $run): View
    {
        $run->load('statements');
        return view('settlements.run-show', compact('run'));
    }

    public function showStatement(SettlementStatement $statement): View
    {
        $statement->load('lineItems', 'approvals');
        return view('settlements.statement-show', compact('statement'));
    }

    public function addAdjustment(Request $request, SettlementStatement $statement): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric'],
            'reason' => ['required', 'string'],
        ]);

        SettlementAdjustment::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'settlement_statement_id' => $statement->id,
            'amount' => $data['amount'],
            'reason' => $data['reason'],
            'created_by' => $request->user()->id,
        ]);

        $statement->lineItems()->create([
            'group_id' => $statement->group_id,
            'company_id' => $statement->company_id,
            'line_type' => 'adjustment',
            'description' => 'Manual adjustment: '.$data['reason'],
            'quantity' => 1,
            'unit_rate' => $data['amount'],
            'amount' => $data['amount'],
        ]);

        $statement->update([
            'adjustment_total' => $statement->lineItems()->where('line_type', 'adjustment')->sum('amount'),
            'grand_total' => $statement->lineItems()->sum('amount'),
        ]);

        return back()->with('status', 'Adjustment applied');
    }

    public function approve(Request $request, SettlementStatement $statement): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'comment' => ['nullable', 'string'],
        ]);

        SettlementApproval::create([
            'group_id' => $request->user()->current_group_id,
            'company_id' => $request->user()->current_company_id,
            'settlement_statement_id' => $statement->id,
            'approved_by' => $request->user()->id,
            'decision' => $data['decision'],
            'comment' => $data['comment'] ?? null,
            'approved_at' => now(),
        ]);

        $statement->update(['status' => $data['decision'] === 'approved' ? 'approved' : 'rejected']);

        return back()->with('status', 'Decision recorded');
    }
}
