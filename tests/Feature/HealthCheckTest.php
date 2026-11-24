<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class HealthCheckTest extends TestCase
{
    /**
     * Test health check endpoint returns 200 and healthy status.
     */
    public function test_health_check_endpoint_returns_healthy(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'healthy',
                'application' => 'operational',
                'database' => 'operational',
            ])
            ->assertJsonStructure([
                'status',
                'application',
                'database',
                'timestamp',
            ]);
    }

    /**
     * Test health check endpoint does not expose sensitive server or database information.
     */
    public function test_health_check_does_not_expose_secrets_or_patient_data(): void
    {
        $response = $this->getJson('/api/health');

        $content = $response->getContent();

        // Ensure no internal env, secrets, or patient fields are exposed
        $this->assertStringNotContainsString('password', strtolower($content));
        $this->assertStringNotContainsString('secret', strtolower($content));
        $this->assertStringNotContainsString('app_key', strtolower($content));
        $this->assertStringNotContainsString('tbcare', strtolower($content));
        $this->assertStringNotContainsString('root', strtolower($content));
        $this->assertStringNotContainsString('patient', strtolower($content));
        $this->assertStringNotContainsString('nik', strtolower($content));
    }
}
