<?php

namespace Modules\{{ModuleNamespace}}\Tests\Feature;

use Tests\TestCase;

class {{ModuleName}}Test extends TestCase
{
    public function test_module_route_loads(): void
    {
        $response = $this->get('/{{module-route}}');
        $response->assertStatus(200);
    }
}
