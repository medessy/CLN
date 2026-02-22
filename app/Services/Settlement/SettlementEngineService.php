<?php

namespace App\Services\Settlement;

use App\Models\Company;
use App\Models\SettlementLineItem;
use App\Models\SettlementRun;
use App\Models\SettlementStatement;
use App\Models\Trip;
use App\Models\Truck;
use Carbon\Carbon;

class SettlementEngineService
{
    public function generate(SettlementRun $run): void
    {
        $start = Carbon::parse($run->period_start)->startOfDay();
        $end = Carbon::parse($run->period_end)->endOfDay();

        $companies = Company::where('group_id', $run->group_id)->where('is_active', true)->get();
        $statements = collect();

        foreach ($companies as $company) {
            $statements[$company->id] = SettlementStatement::updateOrCreate(
                ['settlement_run_id' => $run->id, 'billing_company_id' => $company->id],
                ['group_id' => $run->group_id, 'company_id' => $run->company_id, 'fixed_total' => 0, 'variable_total' => 0, 'adjustment_total' => 0, 'grand_total' => 0, 'status' => 'draft']
            );
            $statements[$company->id]->lineItems()->delete();
        }

        $trucks = Truck::with(['pricingProfile', 'availabilityWindows'])->where('group_id', $run->group_id)->get();

        foreach ($trucks as $truck) {
            $pricing = $truck->pricingProfile;
            if (! $pricing) {
                continue;
            }

            $fixedDaily = (float) $pricing->fixed_daily_rate;
            $windows = $truck->availabilityWindows
                ->where('window_type', 'held')
                ->filter(fn ($w) => Carbon::parse($w->window_end)->gte($start) && Carbon::parse($w->window_start)->lte($end));

            if ($windows->isEmpty()) {
                $days = $start->diffInDays($end) + 1;
                $perCompany = ($fixedDaily * $days) / max(1, $companies->count());
                foreach ($companies as $company) {
                    $this->addLine($statements[$company->id], $truck->id, null, 'fixed', "Idle fixed share for truck {$truck->registration_number}", 1, $perCompany, $perCompany, ['days' => $days]);
                }
            } else {
                foreach ($windows as $window) {
                    $from = Carbon::parse($window->window_start)->max($start);
                    $to = Carbon::parse($window->window_end)->min($end);
                    $hours = max(0, $from->diffInHours($to));
                    $days = (int) ceil($hours / 24);
                    $amount = $fixedDaily * $days;
                    $companyId = $window->company_id;
                    if (isset($statements[$companyId])) {
                        $this->addLine($statements[$companyId], $truck->id, null, 'fixed', "Held fixed cost for truck {$truck->registration_number}", $days, $fixedDaily, $amount, ['window_start' => $from, 'window_end' => $to]);
                    }
                }
            }

            $trips = Trip::with('legs')->where('truck_id', $truck->id)->whereBetween('created_at', [$start, $end])->get();
            foreach ($trips as $trip) {
                foreach ($trip->legs as $leg) {
                    $rate = (float) $pricing->variable_rate_per_km;
                    $km = (float) $leg->distance_km;
                    $amount = $rate * $km;
                    $billingCompanyId = $leg->paying_company_id;
                    if (isset($statements[$billingCompanyId])) {
                        $this->addLine($statements[$billingCompanyId], $truck->id, $trip->id, 'variable', "Variable trip leg {$leg->origin} → {$leg->destination}", $km, $rate, $amount, ['leg_id' => $leg->id]);
                    }
                }
            }
        }

        foreach ($statements as $statement) {
            $fixed = (float) $statement->lineItems()->where('line_type', 'fixed')->sum('amount');
            $variable = (float) $statement->lineItems()->where('line_type', 'variable')->sum('amount');
            $adjustment = (float) $statement->lineItems()->where('line_type', 'adjustment')->sum('amount');
            $statement->update([
                'fixed_total' => round($fixed, 2),
                'variable_total' => round($variable, 2),
                'adjustment_total' => round($adjustment, 2),
                'grand_total' => round($fixed + $variable + $adjustment, 2),
            ]);
        }

        $run->update(['status' => 'generated', 'processed_at' => now()]);
    }

    private function addLine(SettlementStatement $statement, ?int $truckId, ?int $tripId, string $type, string $desc, float $qty, float $unitRate, float $amount, array $metadata = []): SettlementLineItem
    {
        return SettlementLineItem::create([
            'group_id' => $statement->group_id,
            'company_id' => $statement->company_id,
            'settlement_statement_id' => $statement->id,
            'truck_id' => $truckId,
            'trip_id' => $tripId,
            'line_type' => $type,
            'description' => $desc,
            'quantity' => $qty,
            'unit_rate' => $unitRate,
            'amount' => round($amount, 2),
            'metadata' => $metadata,
        ]);
    }
}
