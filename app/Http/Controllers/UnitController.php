<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Unit::query())
                ->addColumn('status', function (Unit $unit) {
                    $class = $unit->is_active ? 'success' : 'secondary';
                    $label = $unit->is_active ? 'Aktif' : 'Nonaktif';

                    return '<span class="badge text-bg-' . $class . '">' . $label . '</span>';
                })
                ->addColumn('actions', function (Unit $unit) {
                    $editUrl = route('units.edit', $unit);
                    $toggleUrl = route('units.toggle', $unit);
                    $buttonClass = $unit->is_active ? 'danger' : 'success';
                    $buttonLabel = $unit->is_active ? 'Nonaktifkan' : 'Aktifkan';

                    return '<div class="text-end text-nowrap">'
                        . '<a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">Ubah</a> '
                        . '<form method="POST" action="' . $toggleUrl . '" class="d-inline" onsubmit="return confirm(\'Ubah status unit ini?\')">'
                        . csrf_field() . method_field('PATCH')
                        . '<button type="submit" class="btn btn-outline-' . $buttonClass . ' btn-sm">' . $buttonLabel . '</button>'
                        . '</form></div>';
                })
                ->rawColumns(['status', 'actions'])
                ->toJson();
        }

        return view('units.index');
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:units,name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Unit::create($data + ['is_active' => true]);

        return redirect()->route('units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('units', 'name')->ignore($unit->id)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $unit->update($data);

        return redirect()->route('units.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function toggle(Unit $unit)
    {
        $unit->update(['is_active' => !$unit->is_active]);

        return back()->with('success', 'Status unit berhasil diubah.');
    }
}
