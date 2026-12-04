<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class AssetsTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    public function array(): array
    {
        return [];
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

    public function title(): string
    {
        return 'Sheet2';
    }
}
