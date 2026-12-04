<?php

namespace Tests\\Unit;

use App\\Services\\ServerMonitoringService;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\Config;
use Illuminate\\Support\\Facades\\Http;
use Tests\\TestCase;

class ServerMonitoringServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_http_endpoint_with_success_response_is_online(): void
    {
        Config::set('server_monitoring.targets', [
            [
                'name' => 'TEST-SERVER',
                'ip' => '192.0.2.10',
                'type' => 'http',
                'url' => 'http://test-server.local/health',
                'service' => 'Test endpoint',
            ],
        ]);

        Http::fake([
            'http://test-server.local/health' => Http::response('OK', 200),
        ]);

        $result = app(ServerMonitoringService::class)->checkAll();

        $this->assertSame('online', $result[0]['status']);
        $this->assertSame(200, $result[0]['http_status']);
    }

    public function test_http_server_error_is_reported_as_degraded(): void
    {
        Config::set('server_monitoring.targets', [
            [
                'name' => 'TEST-SERVER',
                'ip' => '192.0.2.10',
                'type' => 'http',
                'url' => 'http://test-server.local/health',
                'service' => 'Test endpoint',
            ],
        ]);

        Http::fake([
            'http://test-server.local/health' => Http::response('Service unavailable', 503),
        ]);

        $result = app(ServerMonitoringService::class)->checkAll();

        $this->assertSame('degraded', $result[0]['status']);
        $this->assertSame(503, $result[0]['http_status']);
    }
}
