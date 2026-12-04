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

    public function getReplacementPlanInputAttribute(): ?string
    {
        $value = trim((string) $this->replacement_plan);

        if (preg_match('/^(\d{1,2})\/(\d{4})$/', $value, $matches)) {
            return sprintf('%04d-%02d', (int) $matches[2], (int) $matches[1]);
        }

        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value) ? $value : null;
    }

    public function getReplacementPlanDisplayAttribute(): string
    {
        $value = trim((string) $this->replacement_plan);

        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $value, $matches)) {
            return $matches[2] . '/' . $matches[1];
        }

        return $value;
    }
}
