<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Category::query())
                ->addColumn('status', function (Category $category) {
                    $class = $category->is_active ? 'success' : 'secondary';
                    $label = $category->is_active ? 'Aktif' : 'Nonaktif';

                    return '<span class="badge text-bg-' . $class . '">' . $label . '</span>';
                })
                ->addColumn('actions', function (Category $category) {
                    $editUrl = route('categories.edit', $category);
                    $toggleUrl = route('categories.toggle', $category);
                    $buttonClass = $category->is_active ? 'danger' : 'success';
                    $buttonLabel = $category->is_active ? 'Nonaktifkan' : 'Aktifkan';

                    return '<div class="text-end text-nowrap">'
                        . '<a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">Ubah</a> '
                        . '<form method="POST" action="' . $toggleUrl . '" class="d-inline" onsubmit="return confirm(\'Ubah status kategori ini?\')">'
                        . csrf_field() . method_field('PATCH')
                        . '<button type="submit" class="btn btn-outline-' . $buttonClass . ' btn-sm">' . $buttonLabel . '</button>'
                        . '</form></div>';
                })
                ->rawColumns(['status', 'actions'])
                ->toJson();
        }

        return view('categories.index');
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Category::create($data + ['is_active' => true]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'Status kategori berhasil diubah.');
    }
}
