<?php

namespace Tests\Unit;

use App\Services\ServerResourceMonitoringService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServerResourceMonitoringServiceTest extends TestCase
{
    public function test_it_collects_linux_memory_disk_uptime_and_cpu_from_two_samples(): void
    {
        Config::set('server_monitoring.resource_exporters', [
            'TILAKA' => [
                'url' => 'http://192.168.12.201:9100/metrics',
                'platform' => 'linux',
                'boot_metric' => 'node_boot_time_seconds',
            ],
        ]);

        Cache::store('file')->forget('server_monitoring.cpu.tilaka');

        $firstSample = $this->linuxMetrics(100, 50, 20);
        $secondSample = $this->linuxMetrics(110, 53, 22);

        Http::fake([
            '192.168.12.201:9100/metrics' => Http::sequence()
                ->push($firstSample)
                ->push($secondSample),
        ]);

        $service = app(ServerResourceMonitoringService::class);
        $first = $service->collectAll()['TILAKA'];
        $second = $service->collectAll()['TILAKA'];

        $this->assertTrue($first['available']);
        $this->assertNull($first['cpu_percent']);
        $this->assertSame(75.0, $second['memory_percent']);
        $this->assertSame(33.3, $second['cpu_percent']);
        $this->assertSame('/', $second['disks'][0]['name']);
        $this->assertSame(80.0, $second['disks'][0]['percent']);
        $this->assertNotNull($second['uptime_seconds']);
    }

    private function linuxMetrics(float $idle, float $user, float $system): string
    {
        return implode("\n", [
            'node_cpu_seconds_total{cpu="0",mode="idle"} '.$idle,
            'node_cpu_seconds_total{cpu="0",mode="user"} '.$user,
            'node_cpu_seconds_total{cpu="0",mode="system"} '.$system,
            'node_memory_MemTotal_bytes 1073741824',
            'node_memory_MemAvailable_bytes 268435456',
            'node_filesystem_size_bytes{device="/dev/sda5",fstype="ext4",mountpoint="/"} 1000',
            'node_filesystem_avail_bytes{device="/dev/sda5",fstype="ext4",mountpoint="/"} 200',
            'node_boot_time_seconds 1700000000',
        ]);
    }
}
