@extends('layouts.app')

@section('title', 'Data Asset IT')
@section('heading', 'Data Asset IT')

@section('content')
<div class="card content-card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-1">Inventaris Perangkat IT</h6>
                <div class="small text-secondary">Pengelolaan data inventaris perangkat teknologi informasi.</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('assets.dashboard') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-bar-chart-line me-1"></i> Dashboard
                </a>
                <a href="{{ route('assets.export') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Export Excel
                </a>
                <a href="{{ route('assets.import.form') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-arrow-up me-1"></i> Import Excel
                </a>
                <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Asset
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="GET" action="{{ route('assets.index') }}" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama, merek, prosesor, IP..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $item)
                            <option value="{{ $item }}" @selected(request('category') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="department" class="form-select">
                        <option value="">Semua Departemen</option>
                        @foreach($departments as $item)
                            <option value="{{ $item }}" @selected(request('department') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="floor" class="form-select">
                        <option value="">Semua Lantai</option>
                        @foreach($floors as $item)
                            <option value="{{ $item }}" @selected(request('floor') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="location" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $item)
                            <option value="{{ $item }}" @selected(request('location') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="asset_condition" class="form-select">
                        <option value="">Semua Kondisi</option>
                        @foreach($conditions as $item)
                            <option value="{{ $item }}" @selected(request('asset_condition') == $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i> Cari / Filter</button>
                    <a href="{{ route('assets.index') }}" class="btn btn-light btn-sm border">Reset</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table id="assets-table" data-server-side="true" class="table table-hover table-bordered align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th><th>Kode Aset</th><th>Device Name</th><th>Operation System</th><th>Category</th>
                        <th>Department</th><th>Floor</th><th>Location</th><th>Merk</th><th>Processor</th>
                        <th>RAM</th><th>Storage</th><th>IP Address</th><th>Kondisi</th><th>Catatan</th>
                        <th>Rekomendasi</th><th>Rencana Penggantian</th><th>Estimasi Biaya</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#assets-table').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: { url: @json(route('assets.index')), data: function (d) {
            d.search = @json(request('search'));
            d.category = @json(request('category'));
            d.department = @json(request('department'));
            d.floor = @json(request('floor'));
            d.location = @json(request('location'));
            d.asset_condition = @json(request('asset_condition'));
        }},
        columns: [
            { data: 'DT_RowIndex', name: 'id', searchable: false, orderable: false },
            { data: 'asset_code', name: 'asset_code' },
            { data: 'device_name', name: 'device_name' },
            { data: 'operating_system', name: 'operating_system', defaultContent: '-' },
            { data: 'category', name: 'category', defaultContent: '-' },
            { data: 'department', name: 'department', defaultContent: '-' },
            { data: 'floor', name: 'floor', defaultContent: '-' },
            { data: 'location', name: 'location', defaultContent: '-' },
            { data: 'brand', name: 'brand', defaultContent: '-' },
            { data: 'processor', name: 'processor', defaultContent: '-' },
            { data: 'ram', name: 'ram', defaultContent: '-' },
            { data: 'storage', name: 'storage', defaultContent: '-' },
            { data: 'ip_address', name: 'ip_address', defaultContent: '-' },
            { data: 'asset_condition', name: 'asset_condition', defaultContent: '-' },
            { data: 'notes', name: 'notes', defaultContent: '-' },
            { data: 'recommendation', name: 'recommendation', defaultContent: '-' },
            { data: 'replacement_plan', name: 'replacement_plan', defaultContent: '-' },
            { data: 'estimated_cost', name: 'estimated_cost', searchable: false },
            { data: 'actions', name: 'actions', searchable: false, orderable: false }
        ],
        order: [[2, 'asc']]
    });
});
</script>
@endpush
