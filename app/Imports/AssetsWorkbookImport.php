<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AssetsWorkbookImport implements WithMultipleSheets
{
    private AssetsSheetImport $assetsSheet;

    public function __construct()
    {
        $this->assetsSheet = new AssetsSheetImport();
    }

    public function sheets(): array
    {
        return [
            0 => $this->assetsSheet,
        ];
    }

    public function assetsSheet(): AssetsSheetImport
    {
        return $this->assetsSheet;
    }
}
