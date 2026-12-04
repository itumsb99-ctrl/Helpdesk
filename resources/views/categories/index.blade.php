@extends('layouts.app')
@section('title', 'Manajemen Kategori')
@section('heading', 'Manajemen Kategori')
@section('content')
<div class="card content-card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h6 class="fw-bold mb-1">Daftar Kategori Gangguan</h6><div class="small text-secondary">Kategori yang nonaktif tidak dapat dipilih saat membuat tiket.</div></div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
    </div>
    <div class="table-responsive"><table id="categories-table" class="table align-middle w-100" data-server-side="true">
        <thead><tr><th>Nama Kategori</th><th>Deskripsi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody></tbody>
    </table></div>
</div></div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#categories-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: @json(route('categories.index')),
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
