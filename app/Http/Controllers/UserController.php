<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->latest();
        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(fn ($builder) => $builder->where('employee_id', 'like', "%{$term}%")
                ->orWhere('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('unit', 'like', "%{$term}%"));
        }
        if ($request->filled('role') && in_array($request->role, ['admin', 'teknisi', 'pegawai'], true)) $query->where('role', $request->role);
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) $query->where('is_active', $request->status === 'active');

        if ($request->ajax()) {
            return DataTables::eloquent($query)
                ->editColumn('role', fn (User $user) => '<span class="badge text-bg-light border text-capitalize">' . e($user->role) . '</span>')
                ->addColumn('status_label', function (User $user) {
                    $class = $user->is_active ? 'success' : 'secondary';
                    return '<span class="badge text-bg-' . $class . '">' . ($user->is_active ? 'Aktif' : 'Nonaktif') . '</span>';
                })
                ->addColumn('actions', function (User $user) {
                    $html = '<div class="text-end text-nowrap"><a href="' . route('users.edit', $user) . '" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Ubah</a> ';
                    if (auth()->id() !== $user->id) {
                        $label = $user->is_active ? 'Nonaktifkan' : 'Aktifkan';
                        $class = $user->is_active ? 'danger' : 'success';
                        $confirm = $user->is_active ? 'menonaktifkan' : 'mengaktifkan';
                        $html .= '<form method="POST" action="' . route('users.toggle', $user) . '" class="d-inline" onsubmit="return confirm(\'Yakin ingin ' . $confirm . ' akun ini?\')">'
                            . csrf_field() . method_field('PATCH')
                            . '<button type="submit" class="btn btn-sm btn-outline-' . $class . '">' . $label . '</button></form>';
                    }
                    return $html . '</div>';
                })
                ->rawColumns(['role', 'status_label', 'actions'])
                ->toJson();
        }

        return view('users.index');
    }

    public function create() { return view('users.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'string', 'regex:/^SBA[0-9]{3,}$/i', 'max:20', 'unique:users,employee_id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'role' => ['required', 'in:admin,teknisi,pegawai'],
            'unit' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $data['employee_id'] = strtoupper($data['employee_id']);
        User::create($data + ['is_active' => true]);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user) { return view('users.edit', compact('user')); }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'employee_id' => ['required', 'string', 'regex:/^SBA[0-9]{3,}$/i', 'max:20', Rule::unique('users', 'employee_id')->ignore($user->id)],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:admin,teknisi,pegawai'],
            'unit' => ['nullable', 'string', 'max:120'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);
        $data['employee_id'] = strtoupper($data['employee_id']);
        if ($request->user()->is($user) && $data['role'] !== $user->role) return back()->withInput()->withErrors(['role' => 'Anda tidak dapat mengubah role akun sendiri.']);
        if ($user->role === 'admin' && $user->is_active && $data['role'] !== 'admin' && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->withInput()->withErrors(['role' => 'Minimal harus ada satu Admin yang aktif.']);
        }
        if (empty($data['password'])) unset($data['password']);
        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggle(Request $request, User $user)
    {
        if ($request->user()->is($user)) return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        if ($user->role === 'admin' && $user->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1) return back()->withErrors(['user' => 'Minimal harus ada satu Admin yang aktif.']);
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', $user->is_active ? 'Akun pengguna berhasil diaktifkan.' : 'Akun pengguna berhasil dinonaktifkan.');
    }
}
