<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class InternalScheduleTest extends TestCase
{
    public function test_schedule_endpoints_require_the_configured_bearer_token(): void
    {
        config(['services.internal_schedule_token' => 'schedule-secret']);

        Artisan::shouldReceive('call')->never();

        $this->postJson('/internal/schedule/shop')
            ->assertForbidden();

        $this->withHeader('Authorization', 'Bearer invalid-token')
            ->postJson('/internal/schedule/currencies')
            ->assertForbidden();
    }

    public function test_shop_schedule_endpoint_releases_expired_cart_reservations(): void
    {
        config(['services.internal_schedule_token' => 'schedule-secret']);

        Artisan::shouldReceive('call')
            ->once()
            ->with('app:release-expired-cart-reservations')
            ->andReturn(0);

        $this->withHeader('Authorization', 'Bearer schedule-secret')
            ->postJson('/internal/schedule/shop')
            ->assertNoContent();
    }

    public function test_currencies_schedule_endpoint_updates_exchange_rates(): void
    {
        config(['services.internal_schedule_token' => 'schedule-secret']);

        Artisan::shouldReceive('call')
            ->once()
            ->with('app:get-currencies')
            ->andReturn(0);

        $this->withHeader('Authorization', 'Bearer schedule-secret')
            ->postJson('/internal/schedule/currencies')
            ->assertNoContent();
    }
}
