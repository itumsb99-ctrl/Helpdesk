<?php

namespace App\Http\Controllers;

use App\Services\ServerMonitoringService;
use Illuminate\Contracts\View\View;

class ServerMonitoringController extends Controller
{
    public function __invoke(ServerMonitoringService $monitoring): View
    {
        $servers = collect($monitoring->checkAll());

        return view('monitoring.index', [
            'servers' => $servers,
            'onlineCount' => $servers->where('status', 'online')->count(),
            'degradedCount' => $servers->where('status', 'degraded')->count(),
            'offlineCount' => $servers->where('status', 'offline')->count(),
            'checkedAt' => now(),
        ]);
    }
}
