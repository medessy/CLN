<?php

namespace App\Services\Fleet;

use App\Models\FinancingTerm;
use Carbon\Carbon;

class LeaseScheduleService
{
    public function generate(FinancingTerm $term): array
    {
        $principal = (float) $term->purchase_price - (float) $term->down_payment + (float) $term->fees;
        $monthlyRate = ((float) $term->interest_rate_annual / 100) / 12;
        $n = (int) $term->tenor_months;

        $installment = $monthlyRate > 0
            ? ($principal * $monthlyRate) / (1 - pow(1 + $monthlyRate, -$n))
            : $principal / max($n, 1);

        $rows = [];
        $balance = $principal;
        $cursor = Carbon::parse($term->start_date)->startOfDay();

        for ($i = 1; $i <= $n; $i++) {
            $interest = $balance * $monthlyRate;
            $principalComponent = $installment - $interest;
            $closing = max(0, $balance - $principalComponent);
            if ($i === $n) {
                $principalComponent += $closing;
                $installment = $principalComponent + $interest;
                $closing = 0;
            }

            $periodStart = $cursor->copy();
            $periodEnd = $cursor->copy()->endOfMonth();

            $rows[] = [
                'period_month' => $i,
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
                'opening_balance' => round($balance, 2),
                'principal_component' => round($principalComponent, 2),
                'interest_component' => round($interest, 2),
                'installment_amount' => round($installment, 2),
                'closing_balance' => round($closing, 2),
            ];

            $balance = $closing;
            $cursor->addMonth()->startOfMonth();
        }

        return $rows;
    }
}
