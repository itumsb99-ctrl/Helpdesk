@extends('layouts.app')
@section('title','Pengguna')
@section('heading','Manajemen Pengguna')
@section('content')
<div class="card content-card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h6 class="fw-bold mb-1">Daftar Pengguna</h6><div class="small text-secondary">Kelola akun Admin, Teknisi, dan Pegawai.</div></div>
        <a class="btn btn-primary btn-sm" href="{{ route('users.create') }}"><i class="bi bi-person-plus me-1"></i>Tambah Pengguna</a>
    </div>
    <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-3">
        <div class="col-md-5"><input name="q" class="form-control" placeholder="Cari nomor pegawai, nama, email, atau unit..." value="{{ request('q') }}"></div>
        <div class="col-md-3"><select name="role" class="form-select"><option value="">Semua Role</option><option value="admin" @selected(request('role')==='admin')>Admin</option><option value="teknisi" @selected(request('role')==='teknisi')>Teknisi</option><option value="pegawai" @selected(request('role')==='pegawai')>Pegawai</option></select></div>
        <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua Status</option><option value="active" @selected(request('status')==='active')>Aktif</option><option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option></select></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-outline-primary w-100">Filter</button><a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
    <div class="table-responsive"><table id="users-table" data-server-side="true" class="table align-middle w-100">
      <thead><tr><th>Nomor Pegawai</th><th>Nama</th><th>Email</th><th>Role</th><th>Unit / Instalasi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody></tbody>
    </table></div>
</div></div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: @json(route('users.index')), data: function (d) {
            d.q = @json(request('q'));
            d.role = @json(request('role'));
            d.status = @json(request('status'));
        }},
        columns: [
            { data: 'employee_id', name: 'employee_id' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'role', name: 'role', searchable: false },
            { data: 'unit', name: 'unit', defaultContent: '-' },
            { data: 'status_label', name: 'is_active', searchable: false },
            { data: 'actions', name: 'actions', searchable: false, orderable: false }
        ],
        order: [[1, 'asc']]
    });
});
</script>
@endpush
