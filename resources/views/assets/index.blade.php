@extends('layouts.app')

@section('title', 'Data Asset IT')
@section('heading', 'Data Asset IT')

@section('content')

<div class="card content-card">
    <div class="card-body">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-1">Inventaris Perangkat IT</h6>
                <div class="small text-secondary">
                    Pengelolaan data inventaris perangkat teknologi informasi.
                </div>
            </div>

            <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Asset
            </a>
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
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama, merek, prosesor, IP..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $item)
                            <option value="{{ $item }}" @selected(request('category') == $item)>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="department" class="form-select">
                        <option value="">Semua Departemen</option>
                        @foreach($departments as $item)
                            <option value="{{ $item }}" @selected(request('department') == $item)>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="floor" class="form-select">
                        <option value="">Semua Lantai</option>
                        @foreach($floors as $item)
                            <option value="{{ $item }}" @selected(request('floor') == $item)>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="location" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $item)
                            <option value="{{ $item }}" @selected(request('location') == $item)>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="asset_condition" class="form-select">
                        <option value="">Semua Kondisi</option>
                        @foreach($conditions as $item)
                            <option value="{{ $item }}" @selected(request('asset_condition') == $item)>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary btn-sm">
                        <i class="bi bi-search me-1"></i> Cari / Filter
                    </button>

                    <a href="{{ route('assets.index') }}" class="btn btn-light btn-sm border">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="small text-secondary">
                Menampilkan {{ $assets->firstItem() ?? 0 }}
                - {{ $assets->lastItem() ?? 0 }}
                dari {{ $assets->total() }} perangkat
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Device Name</th>
                        <th>Operation System</th>
                        <th>Category</th>
                        <th>Department</th>
                        <th>Floor</th>
                        <th>Location</th>
                        <th>Merk</th>
                        <th>Processor</th>
                        <th>RAM</th>
                        <th>Storage</th>
                        <th>IP Address</th>
                        <th>Kondisi</th>
                        <th>Catatan</th>
                        <th>Rekomendasi</th>
                        <th>Rencana Penggantian</th>
                        <th>Estimasi Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($assets as $index => $asset)
                        <tr>
                            <td>{{ $assets->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $asset->device_name }}</td>
                            <td>{{ $asset->operating_system ?: '-' }}</td>
                            <td>{{ $asset->category ?: '-' }}</td>
                            <td>{{ $asset->department ?: '-' }}</td>
                            <td>{{ $asset->floor ?: '-' }}</td>
                            <td>{{ $asset->location ?: '-' }}</td>
                            <td>{{ $asset->brand ?: '-' }}</td>
                            <td>{{ $asset->processor ?: '-' }}</td>
                            <td>{{ $asset->ram ?: '-' }}</td>
                            <td>{{ $asset->storage ?: '-' }}</td>
                            <td>{{ $asset->ip_address ?: '-' }}</td>
                            <td>{{ $asset->asset_condition ?: '-' }}</td>
                            <td>{{ $asset->notes ?: '-' }}</td>
                            <td>{{ $asset->recommendation ?: '-' }}</td>
                            <td>{{ $asset->replacement_plan ?: '-' }}</td>
                            <td>
                                {{ $asset->estimated_cost !== null
                                    ? 'Rp ' . number_format((float) $asset->estimated_cost, 0, ',', '.')
                                    : '-' }}
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('assets.edit', $asset) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    Ubah
                                </a>
                                <form method="POST" action="{{ route('assets.destroy', $asset) }}" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data aset ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="18" class="text-center text-secondary py-4">
                                Belum ada data aset IT.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $assets->links() }}

    </div>
</div>

@endsection
