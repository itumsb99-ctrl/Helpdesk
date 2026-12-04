<?php

namespace App\Imports;

use App\Models\Asset;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithLimit;
use Maatwebsite\Excel\Concerns\WithStartRow;

class AssetsSheetImport implements ToCollection, WithStartRow, WithLimit
{
    private int $excelRowNumber = 2;
    private int $importedCount = 0;
    private int $updatedCount = 0;
    private int $skippedCount = 0;

    public function collection(Collection $rows): void
    {
        $seenCodes = [];

        foreach ($rows as $row) {
            $values = $row->toArray();
            $assetCode = strtoupper(trim((string) ($values[17] ?? '')));

            if ($assetCode !== '') {
                if (isset($seenCodes[$assetCode])) {
                    throw ValidationException::withMessages([
                        'file' => "Kode aset {$assetCode} muncul lebih dari satu kali dalam file Excel.",
                    ]);
                }

                $seenCodes[$assetCode] = true;
            }
        }

        foreach ($rows as $row) {
            $rowNumber = $this->excelRowNumber++;
            $values = $row->toArray();
            $deviceName = trim((string) ($values[1] ?? ''));

            if ($deviceName === '') {
                $this->skippedCount++;
                continue;
            }

            $assetCode = strtoupper(trim((string) ($values[17] ?? '')));
            $data = [
                'device_name' => $deviceName,
                'operating_system' => $this->clean($values[2] ?? null),
                'category' => $this->clean($values[3] ?? null),
                'department' => $this->clean($values[4] ?? null),
                'floor' => $this->clean($values[5] ?? null),
                'location' => $this->clean($values[6] ?? null),
                'brand' => $this->clean($values[7] ?? null),
                'processor' => $this->clean($values[8] ?? null),
                'ram' => $this->clean($values[9] ?? null),
                'storage' => $this->clean($values[10] ?? null),
                'ip_address' => $this->clean($values[11] ?? null),
                'asset_condition' => $this->clean($values[12] ?? null),
                'notes' => $this->clean($values[13] ?? null),
                'recommendation' => $this->clean($values[14] ?? null),
                'replacement_plan' => $this->normalizeReplacementPlan($values[15] ?? null),
                'estimated_cost' => is_numeric($values[16] ?? null) ? $values[16] : null,
            ];

            if ($assetCode !== '') {
                $asset = Asset::firstOrNew(['asset_code' => $assetCode]);
                $data['asset_code'] = $assetCode;
            } else {
                // Legacy/blank-code import compatibility; new template users should retain the generated code.
                $sourceKey = 'Assets_IT:' . $rowNumber;
                $asset = Asset::where('source_key', $sourceKey)->first() ?? new Asset();
                if (!$asset->exists) {
                    $data['source_key'] = $sourceKey;
                }
            }

            $wasExisting = $asset->exists;
            $asset->fill($data)->save();

            if ($wasExisting) {
                $this->updatedCount++;
            } else {
                $this->importedCount++;
            }
        }
    }

    public function startRow(): int
    {
        return 2;
    }

    public function limit(): int
    {
        return 207;
    }

    private function normalizeReplacementPlan(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m');
        }

        if (is_numeric($value)) {
            try {
                return Date::excelToDateTimeObject((float) $value)->format('Y-m');
            } catch (\Throwable $exception) {
                return $this->clean($value);
            }
        }

        $value = trim((string) $value);

        if (preg_match('/^(\d{1,2})\/(\d{4})$/', $value, $matches)) {
            return sprintf('%04d-%02d', (int) $matches[2], (int) $matches[1]);
        }

        return $value;
    }

    private function clean(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    public function importedCount(): int { return $this->importedCount; }
    public function updatedCount(): int { return $this->updatedCount; }
    public function skippedCount(): int { return $this->skippedCount; }
}
