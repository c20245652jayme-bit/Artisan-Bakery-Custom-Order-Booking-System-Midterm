<?php

namespace Tests\Feature;

use App\Services\BakeryOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_bakery_order_service_is_registered_as_a_singleton(): void
    {
        $first = app(BakeryOrderService::class);
        $second = app(BakeryOrderService::class);

        $this->assertSame($first, $second);
    }

}
