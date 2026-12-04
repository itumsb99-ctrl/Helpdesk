@extends('layouts.app')
@section('title', 'Manajemen Unit')
@section('heading', 'Manajemen Unit Rumah Sakit')
@section('content')
<div class="card content-card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h6 class="fw-bold mb-1">Daftar Unit / Instalasi</h6><div class="small text-secondary">Unit nonaktif tidak tersedia pada formulir tiket baru.</div></div>
        <a href="{{ route('units.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Unit</a>
    </div>
    <div class="table-responsive"><table id="units-table" class="table align-middle w-100" data-server-side="true">
        <thead><tr><th>Nama Unit</th><th>Deskripsi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody></tbody>
    </table></div>
</div></div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#units-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: @json(route('units.index')),
        columns: [
            { data: 'name', name: 'name' },
            { data: 'description', name: 'description', defaultContent: '-' },
            { data: 'status', name: 'is_active', searchable: false, orderable: true },
            { data: 'actions', name: 'actions', searchable: false, orderable: false }
        ],
        order: [[0, 'asc']]
    });
});
</script>
@endpush
