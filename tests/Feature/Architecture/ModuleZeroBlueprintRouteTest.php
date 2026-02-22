<?php

namespace Tests\Feature\Architecture;

use Tests\TestCase;

class ModuleZeroBlueprintRouteTest extends TestCase
{
    public function test_module_zero_blueprint_route_is_accessible(): void
    {
        $response = $this->get(route('architecture.module-0.blueprint'));

        $response->assertOk();
        $response->assertSee('Collaborative Logistics Network — Module 0');
    }
}
