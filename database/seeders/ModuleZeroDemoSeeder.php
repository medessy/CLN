<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModuleZeroDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@cln.test'],
            [
                'name' => 'CLN Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'ops@cln.test'],
            [
                'name' => 'CLN Ops User',
                'password' => Hash::make('password'),
            ]
        );
    }
}
