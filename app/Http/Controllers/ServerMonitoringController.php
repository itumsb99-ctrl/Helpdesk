<?php

namespace App\Http\Controllers;

use App\Models\ServerMonitoringLog;
use App\Services\ServerMonitoringService;
use App\Services\ServerResourceMonitoringService;
use Illuminate\Contracts\View\View;

class ServerMonitoringController extends Controller
{
    public function __invoke(
        ServerMonitoringService $monitoring,
        ServerResourceMonitoringService $resources
    ): View {
        $servers = collect($monitoring->checkAll());
        $resourceMetrics = $resources->collectAll();
        $history = ServerMonitoringLog::query()
            ->latest('checked_at')
            ->limit(20)
            ->get();

        return view('monitoring.index', [
            'servers' => $servers,
            'resourceMetrics' => $resourceMetrics,
            'onlineCount' => $servers->where('status', 'online')->count(),
            'degradedCount' => $servers->where('status', 'degraded')->count(),
            'offlineCount' => $servers->where('status', 'offline')->count(),
            'checkedAt' => now(),
            'history' => $history,
        ]);
    }
}
