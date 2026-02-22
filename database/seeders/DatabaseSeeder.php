<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            ModuleZeroDemoSeeder::class,
            RolesAndPermissionsSeeder::class,
            ModuleOneDemoSeeder::class,
            ModuleTwoFleetSeeder::class,
            ModuleThreeOperationsSeeder::class,
            ModuleFourTrackingSeeder::class,
            ModuleFiveSettlementSeeder::class,
        ]);
    }
}
