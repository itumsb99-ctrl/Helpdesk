<?php

namespace App\Http\Controllers;

use App\Exports\AssetsExport;
use App\Exports\AssetsTemplateExport;
use App\Imports\AssetsWorkbookImport;
use App\Models\Asset;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class AssetController extends Controller
{
    public function dashboard()
    {
        $totalAssets = Asset::count();
        $totalCategories = Asset::whereNotNull('category')->where('category', '!=', '')->distinct()->count('category');
        $totalFloors = Asset::whereNotNull('floor')->where('floor', '!=', '')->distinct()->count('floor');
        $totalEstimatedCost = Asset::sum('estimated_cost');

        $categoryStats = Asset::selectRaw('category, COUNT(*) as total')
            ->whereNotNull('category')->where('category', '!=', '')
            ->groupBy('category')->orderByDesc('total')->get();

        $floorStats = Asset::selectRaw('floor, COUNT(*) as total')
            ->whereNotNull('floor')->where('floor', '!=', '')
            ->groupBy('floor')->orderBy('floor')->get();

        $conditionStats = Asset::selectRaw('asset_condition, COUNT(*) as total')
            ->whereNotNull('asset_condition')->where('asset_condition', '!=', '')
            ->groupBy('asset_condition')->orderByDesc('total')->get();

        return view('assets.dashboard', compact(
            'totalAssets', 'totalCategories', 'totalFloors', 'totalEstimatedCost',
            'categoryStats', 'floorStats', 'conditionStats'
        ));
    }

    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('asset_code', 'like', "%{$search}%")
                    ->orWhere('device_name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('processor', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        foreach (['category', 'department', 'floor', 'location', 'asset_condition'] as $filter) {
            if ($request->filled($filter)) $query->where($filter, $request->input($filter));
        }

        if ($request->ajax()) {
            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('replacement_plan', fn (Asset $asset) => $asset->replacement_plan ? $asset->replacement_plan_display : '-')
                ->editColumn('estimated_cost', fn (Asset $asset) => $asset->estimated_cost !== null
                    ? 'Rp ' . number_format((float) $asset->estimated_cost, 0, ',', '.') : '-')
                ->addColumn('actions', function (Asset $asset) {
                    return '<div class="text-nowrap">'
                        . '<a href="' . route('assets.edit', $asset) . '" class="btn btn-outline-primary btn-sm">Ubah</a> '
                        . '<form method="POST" action="' . route('assets.destroy', $asset) . '" class="d-inline" onsubmit="return confirm(\'Yakin ingin menghapus data aset ini?\')">'
                        . csrf_field() . method_field('DELETE')
                        . '<button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button></form></div>';
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        $categories = Asset::whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');
        $departments = Asset::whereNotNull('department')->where('department', '!=', '')->distinct()->orderBy('department')->pluck('department');
        $floors = Asset::whereNotNull('floor')->where('floor', '!=', '')->distinct()->orderBy('floor')->pluck('floor');
        $locations = Asset::whereNotNull('location')->where('location', '!=', '')->distinct()->orderBy('location')->pluck('location');
        $conditions = Asset::whereNotNull('asset_condition')->where('asset_condition', '!=', '')->distinct()->orderBy('asset_condition')->pluck('asset_condition');

        return view('assets.index', compact('categories', 'departments', 'floors', 'locations', 'conditions'));
    }

    public function create()
    {
        $categories = Asset::whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category');
        $floors = Asset::whereNotNull('floor')->where('floor', '!=', '')
            ->distinct()->orderBy('floor')->pluck('floor');
        $conditions = Asset::whereNotNull('asset_condition')->where('asset_condition', '!=', '')
            ->distinct()->orderBy('asset_condition')->pluck('asset_condition');

        return view('assets.create', compact('categories', 'floors', 'conditions'));
    }

    public function store(Request $request)
    {
        $request->merge(['asset_code' => $request->filled('asset_code') ? strtoupper(trim($request->input('asset_code'))) : null]);

        $data = $request->validate([
            'asset_code' => ['nullable', 'string', 'max:50', 'unique:assets,asset_code'],
            'device_name' => ['required', 'string', 'max:150'],
            'operating_system' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:150'],
            'floor' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:100'],
            'processor' => ['nullable', 'string', 'max:150'],
            'ram' => ['nullable', 'string', 'max:50'],
            'storage' => ['nullable', 'string', 'max:100'],
            'ip_address' => ['nullable', 'ip'],
            'asset_condition' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'recommendation' => ['nullable', 'string'],
            'replacement_plan' => ['nullable', 'date_format:Y-m'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        Asset::create($data);

        return redirect()->route('assets.index')->with('success', 'Data aset IT berhasil ditambahkan.');
    }

    public function export()
    {
        $filename = 'data_asset_it_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new AssetsExport(), $filename);
    }

    public function importForm()
    {
        return view('assets.import');
    }

    public function downloadTemplate()
    {
        return Excel::download(new AssetsTemplateExport(), 'template_data_asset_it.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ]);

        $import = new AssetsWorkbookImport();
        Excel::import($import, $request->file('file'));

        $sheet = $import->assetsSheet();

        return redirect()->route('assets.index')->with(
            'success',
            'Import selesai. ' . $sheet->importedCount() . ' data baru ditambahkan, '
            . $sheet->updatedCount() . ' data sumber diperbarui, dan '
            . $sheet->skippedCount() . ' baris tanpa Device Name dilewati.'
        );
    }

    public function edit(string $id)
    {
        $asset = Asset::findOrFail($id);

        $categories = Asset::whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category');
        $floors = Asset::whereNotNull('floor')->where('floor', '!=', '')
            ->distinct()->orderBy('floor')->pluck('floor');
        $conditions = Asset::whereNotNull('asset_condition')->where('asset_condition', '!=', '')
            ->distinct()->orderBy('asset_condition')->pluck('asset_condition');

        return view('assets.edit', compact('asset', 'categories', 'floors', 'conditions'));
    }

    public function update(Request $request, string $id)
    {
        $asset = Asset::findOrFail($id);

        $data = $request->validate([
            'device_name' => ['required', 'string', 'max:150'],
            'operating_system' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:150'],
            'floor' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:100'],
            'processor' => ['nullable', 'string', 'max:150'],
            'ram' => ['nullable', 'string', 'max:50'],
            'storage' => ['nullable', 'string', 'max:100'],
            'ip_address' => ['nullable', 'ip'],
            'asset_condition' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'recommendation' => ['nullable', 'string'],
            'replacement_plan' => ['nullable', 'date_format:Y-m'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $asset->update($data);

        return redirect()->route('assets.index')->with('success', 'Data aset IT berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Asset::findOrFail($id)->delete();

        return redirect()->route('assets.index')->with('success', 'Data aset IT berhasil dihapus.');
    }
}
