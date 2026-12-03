<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServerMonitoringLog extends Model
{
    protected $fillable = [
        'name',
        'ip',
        'service',
        'status',
        'latency_ms',
        'http_status',
        'detail',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
        ];
    }
}
