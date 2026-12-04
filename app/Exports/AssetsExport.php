<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AssetsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $rowNumber = 0;

    public function collection()
    {
        return Asset::orderBy('device_name')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Device Name',
            'Operation System',
            'Category',
            'Department',
            'Floor',
            'Location',
            'Merk',
            'Processor',
            'RAM',
            'Storage',
            'IP Address',
            'Kondisi',
            'Catatan',
            'Rekomendasi',
            'Rencana Penggantian (Bulan/Tahun)',
            'Estimasi Biaya',
            'Asset Code',
        ];
    }

    public function map($asset): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $asset->device_name,
            $asset->operating_system,
            $asset->category,
            $asset->department,
            $asset->floor,
            $asset->location,
            $asset->brand,
            $asset->processor,
            $asset->ram,
            $asset->storage,
            $asset->ip_address,
            $asset->asset_condition,
            $asset->notes,
            $asset->recommendation,
            $asset->replacement_plan_display,
            $asset->estimated_cost,
            $asset->asset_code,
        ];
    }
}
