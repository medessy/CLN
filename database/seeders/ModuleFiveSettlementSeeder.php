<?php

namespace Database\Seeders;

use App\Models\SettlementRun;
use App\Models\User;
use App\Services\Settlement\SettlementEngineService;
use Illuminate\Database\Seeder;

class ModuleFiveSettlementSeeder extends Seeder
{
    public function run(): void
    {
        $ops = User::where('email', 'ops@cln.test')->first();
        if (! $ops || ! $ops->current_company_id) {
            return;
        }

        $run = SettlementRun::updateOrCreate(
            [
                'group_id' => $ops->current_group_id,
                'company_id' => $ops->current_company_id,
                'period_type' => 'monthly',
                'period_start' => now()->startOfMonth()->toDateString(),
                'period_end' => now()->endOfMonth()->toDateString(),
            ],
            [
                'status' => 'processing',
                'created_by' => $ops->id,
            ]
        );

        app(SettlementEngineService::class)->generate($run);
    }
}
