<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_expected_roles_are_seeded(): void
    {
        $this->seed();

        $this->assertTrue(Role::where('name', 'super-admin')->exists());
        $this->assertTrue(Role::where('name', 'ops')->exists());
        $this->assertTrue(Role::where('name', 'finance')->exists());
    }
}
