<?php

namespace App\Services;

use App\Models\ServerMonitoringLog;
use Illuminate\Support\Facades\Http;
use Throwable;

class ServerMonitoringService
{
    /**
     * Check all configured targets and save each result as monitoring history.
     */
    public function checkAll(): array
    {
        return collect(config('server_monitoring.targets', []))
            ->map(fn (array $target) => $this->check($target))
            ->all();
    }

    private function check(array $target): array
    {
        $startedAt = microtime(true);

        if (($target['type'] ?? 'http') === 'tcp') {
            return $this->checkTcp($target, $startedAt);
        }

        return $this->checkHttp($target, $startedAt);
    }

    private function checkHttp(array $target, float $startedAt): array
    {
        try {
            $response = Http::connectTimeout(2)
                ->timeout(5)
                ->get($target['url']);

            $statusCode = $response->status();
            $status = $statusCode >= 200 && $statusCode < 400
                ? 'online'
                : 'degraded';

            return $this->result($target, $status, $startedAt, [
                'http_status' => $statusCode,
                'detail' => 'HTTP '.$statusCode,
            ]);
        } catch (Throwable $exception) {
            return $this->result($target, 'offline', $startedAt, [
                'http_status' => null,
                'detail' => 'Tidak dapat terhubung ke endpoint aplikasi',
            ]);
        }
    }

    private function checkTcp(array $target, float $startedAt): array
    {
        $connection = @fsockopen(
            $target['ip'],
            (int) $target['port'],
            $errorCode,
            $errorMessage,
            3
        );

        if (is_resource($connection)) {
            fclose($connection);

            return $this->result($target, 'online', $startedAt, [
                'http_status' => null,
                'detail' => 'TCP port '.$target['port'].' terbuka',
            ]);
        }

        return $this->result($target, 'offline', $startedAt, [
            'http_status' => null,
            'detail' => 'TCP port '.$target['port'].' tidak dapat dijangkau',
        ]);
    }

    private function result(array $target, string $status, float $startedAt, array $extra = []): array
    {
        $result = array_merge([
            'name' => $target['name'],
            'ip' => $target['ip'],
            'service' => $target['service'] ?? 'Layanan',
            'status' => $status,
            'latency_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            'checked_at' => now(),
        ], $extra);

        ServerMonitoringLog::create([
            'name' => $result['name'],
            'ip' => $result['ip'],
            'service' => $result['service'],
            'status' => $result['status'],
            'latency_ms' => $result['latency_ms'],
            'http_status' => $result['http_status'],
            'detail' => $result['detail'],
            'checked_at' => $result['checked_at'],
        ]);

        return $result;
    }
}
