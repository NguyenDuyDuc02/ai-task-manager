<?php

namespace Tests\Feature;

use Tests\TestCase;

class TaskApiTest extends TestCase
{
    public function test_task_api_route_is_registered(): void
    {
        $this->assertTrue(
            collect(app('router')->getRoutes())->contains(
                fn ($route) => $route->uri() === 'api/tasks'
            )
        );
    }
}
