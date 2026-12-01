<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'source_key',
        'device_name',
        'operating_system',
        'category',
        'department',
        'floor',
        'location',
        'brand',
        'processor',
        'ram',
        'storage',
        'ip_address',
        'asset_condition',
        'notes',
        'recommendation',
        'replacement_plan',
        'estimated_cost',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
        ];
    }
}
