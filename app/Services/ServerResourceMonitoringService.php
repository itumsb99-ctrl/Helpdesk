<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ServerResourceMonitoringService
{
    /**
     * Read current CPU, memory, disk and uptime metrics from configured exporters.
     * CPU utilization is calculated from two counter samples cached per server.
     */
    public function collectAll(): array
    {
        $exporters = config('server_monitoring.resource_exporters', []);

        return collect($exporters)
            ->mapWithKeys(fn (array $exporter, string $name) => [$name => $this->collect($name, $exporter)])
            ->all();
    }

    private function collect(string $name, array $exporter): array
    {
        try {
            $response = Http::connectTimeout(2)->timeout(5)->get($exporter['url']);

            if (! $response->successful()) {
                return $this->unavailable('Exporter HTTP '.$response->status());
            }

            $samples = $this->parseMetrics($response->body());
            $cpu = $this->cpuUsage($name, $samples, $exporter['platform']);
            $memory = $this->memoryUsage($samples, $exporter['platform']);
            $disks = $this->diskUsage($samples, $exporter['platform']);
            $bootTime = $this->firstValue($samples, $exporter['boot_metric']);

            return [
                'available' => true,
                'cpu_percent' => $cpu,
                'memory_percent' => $memory['percent'],
                'memory_used_bytes' => $memory['used'],
                'memory_total_bytes' => $memory['total'],
                'disks' => $disks,
                'uptime_seconds' => $bootTime !== null ? max(0, time() - (int) $bootTime) : null,
                'error' => null,
            ];
        } catch (Throwable $exception) {
            return $this->unavailable('Exporter tidak dapat dijangkau');
        }
    }

    private function parseMetrics(string $body): array
    {
        $samples = [];

        foreach (preg_split('/\r?\n/', $body) as $line) {
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (! preg_match('/^([a-zA-Z_:][a-zA-Z0-9_:]*)(?:\{([^}]*)\})?\s+([+-]?(?:\d+\.?\d*|\.\d+)(?:[eE][+-]?\d+)?)$/', trim($line), $match)) {
                continue;
            }

            $labels = [];
            if (! empty($match[2])) {
                preg_match_all('/([a-zA-Z_][a-zA-Z0-9_]*)="((?:\\\\.|[^"])*)"/', $match[2], $labelMatches, PREG_SET_ORDER);
                foreach ($labelMatches as $label) {
                    $labels[$label[1]] = stripcslashes($label[2]);
                }
            }

            $samples[$match[1]][] = ['labels' => $labels, 'value' => (float) $match[3]];
        }

        return $samples;
    }

    private function cpuUsage(string $name, array $samples, string $platform): ?float
    {
        $metric = $platform === 'windows' ? 'windows_cpu_time_seconds_total' : 'node_cpu_seconds_total';
        $rows = $samples[$metric] ?? [];

        if ($rows === []) {
            return null;
        }

        $total = 0.0;
        $idle = 0.0;

        foreach ($rows as $row) {
            $total += $row['value'];
            if (($row['labels']['mode'] ?? '') === 'idle') {
                $idle += $row['value'];
            }
        }

        $key = 'server_monitoring.cpu.'.strtolower($name);
        $previous = Cache::store('file')->get($key);
        Cache::store('file')->put($key, ['total' => $total, 'idle' => $idle], now()->addMinutes(10));

        if (! is_array($previous) || $total <= $previous['total'] || $idle < $previous['idle']) {
            return null;
        }

        $totalDelta = $total - $previous['total'];
        if ($totalDelta <= 0) {
            return null;
        }

        return round(max(0, min(100, 100 * (1 - (($idle - $previous['idle']) / $totalDelta)))), 1);
    }

    private function memoryUsage(array $samples, string $platform): array
    {
        if ($platform === 'windows') {
            $total = $this->firstValue($samples, 'windows_memory_physical_total_bytes');
            $free = $this->firstValue($samples, 'windows_memory_physical_free_bytes');
        } else {
            $total = $this->firstValue($samples, 'node_memory_MemTotal_bytes');
            $free = $this->firstValue($samples, 'node_memory_MemAvailable_bytes');
        }

        $used = $total !== null && $free !== null ? max(0, $total - $free) : null;

        return [
            'total' => $total,
            'used' => $used,
            'percent' => $total > 0 && $used !== null ? round(($used / $total) * 100, 1) : null,
        ];
    }

    private function diskUsage(array $samples, string $platform): array
    {
        $sizeMetric = $platform === 'windows' ? 'windows_logical_disk_size_bytes' : 'node_filesystem_size_bytes';
        $freeMetric = $platform === 'windows' ? 'windows_logical_disk_free_bytes' : 'node_filesystem_avail_bytes';
        $freeByLabel = [];

        foreach ($samples[$freeMetric] ?? [] as $row) {
            $label = $platform === 'windows'
                ? ($row['labels']['volume'] ?? '')
                : ($row['labels']['mountpoint'] ?? '');
            if ($label !== '') {
                $freeByLabel[$label] = $row['value'];
            }
        }

        $disks = [];
        foreach ($samples[$sizeMetric] ?? [] as $row) {
            $label = $platform === 'windows'
                ? ($row['labels']['volume'] ?? '')
                : ($row['labels']['mountpoint'] ?? '');
            if ($label === '' || ! isset($freeByLabel[$label]) || $row['value'] <= 0) {
                continue;
            }

            if ($platform === 'linux' && ($row['labels']['fstype'] ?? '') !== 'ext4') {
                continue;
            }

            $total = $row['value'];
            $free = $freeByLabel[$label];
            $disks[] = [
                'name' => $label,
                'used_bytes' => max(0, $total - $free),
                'total_bytes' => $total,
                'percent' => round((($total - $free) / $total) * 100, 1),
            ];
        }

        return $disks;
    }

    private function firstValue(array $samples, string $metric): ?float
    {
        return isset($samples[$metric][0]) ? $samples[$metric][0]['value'] : null;
    }

    private function unavailable(string $message): array
    {
        return [
            'available' => false,
            'cpu_percent' => null,
            'memory_percent' => null,
            'memory_used_bytes' => null,
            'memory_total_bytes' => null,
            'disks' => [],
            'uptime_seconds' => null,
            'error' => $message,
        ];
    }
}
