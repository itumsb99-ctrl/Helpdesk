<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'asset_code',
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

    protected static function booted(): void
    {
        static::creating(function (Asset $asset): void {
            if (blank($asset->asset_code)) {
                $asset->asset_code = static::generateAssetCode();
            } else {
                $asset->asset_code = strtoupper(trim($asset->asset_code));
            }
        });
    }

    public static function generateAssetCode(): string
    {
        $codes = static::query()
            ->where('asset_code', 'like', 'AST-IT-%')
            ->pluck('asset_code');

        $highest = 0;

        foreach ($codes as $code) {
            if (preg_match('/^AST-IT-(\d+)$/', $code, $matches)) {
                $highest = max($highest, (int) $matches[1]);
            }
        }

        do {
            $highest++;
            $candidate = 'AST-IT-' . str_pad((string) $highest, 4, '0', STR_PAD_LEFT);
        } while (static::where('asset_code', $candidate)->exists());

        return $candidate;
    }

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
