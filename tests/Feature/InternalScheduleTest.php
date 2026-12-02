<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class InternalScheduleTest extends TestCase
{
    public function test_schedule_endpoint_requires_the_configured_bearer_token(): void
    {
        config(['services.internal_schedule_token' => 'schedule-secret']);

        Artisan::shouldReceive('call')->never();

        $this->postJson('/internal/schedule')
            ->assertForbidden();

        $this->withHeader('Authorization', 'Bearer invalid-token')
            ->postJson('/internal/schedule')
            ->assertForbidden();
    }

    public function test_schedule_endpoint_runs_only_the_scheduler(): void
    {
        config(['services.internal_schedule_token' => 'schedule-secret']);

        Artisan::shouldReceive('call')
            ->once()
            ->with('schedule:run')
            ->andReturn(0);

        $this->withHeader('Authorization', 'Bearer schedule-secret')
            ->postJson('/internal/schedule')
            ->assertNoContent();
    }
}
