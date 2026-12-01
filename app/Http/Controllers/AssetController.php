<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::query();

        // Search device name, brand, processor, and IP address.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('device_name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('processor', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // Filter asset inventory.
        $filters = [
            'category',
            'department',
            'floor',
            'location',
            'asset_condition',
        ];

        foreach ($filters as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        $assets = $query
            ->orderBy('device_name')
            ->paginate(15)
            ->withQueryString();

        // Build filter options from existing asset data.
        $categories = Asset::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $departments = Asset::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $floors = Asset::whereNotNull('floor')
            ->where('floor', '!=', '')
            ->distinct()
            ->orderBy('floor')
            ->pluck('floor');

        $locations = Asset::whereNotNull('location')
            ->where('location', '!=', '')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        $conditions = Asset::whereNotNull('asset_condition')
            ->where('asset_condition', '!=', '')
            ->distinct()
            ->orderBy('asset_condition')
            ->pluck('asset_condition');

        return view('assets.index', compact(
            'assets',
            'categories',
            'departments',
            'floors',
            'locations',
            'conditions'
        ));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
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
            'replacement_plan' => ['nullable', 'string', 'max:50'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        Asset::create($data);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset IT berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $asset = Asset::findOrFail($id);

        return view('assets.edit', compact('asset'));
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
            'replacement_plan' => ['nullable', 'string', 'max:50'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $asset->update($data);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset IT berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset IT berhasil dihapus.');
    }
}
