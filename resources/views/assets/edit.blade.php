@extends('layouts.app')

@section('title', 'Ubah Asset IT')
@section('heading', 'Ubah Asset IT')

@section('content')
<div class="card content-card">
    <div class="card-body">
        <div class="mb-3">
            <h6 class="fw-bold mb-1">Perbarui Informasi Perangkat IT</h6>
            <div class="small text-secondary">Isi informasi perangkat. Kolom bertanda * wajib diisi.</div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('assets.update', $asset) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="asset_code" class="form-label">Kode Aset *</label>
                    <input type="text" id="asset_code" class="form-control"
                           value="{{ $asset->asset_code }}" readonly>
                    <div class="form-text">Kode aset bersifat tetap dan tidak dapat diubah setelah dibuat.</div>
                </div>

                <div class="col-md-6">
                    <label for="device_name" class="form-label">Device Name *</label>
                    <input type="text" id="device_name" name="device_name" class="form-control"
                           maxlength="150" value="{{ old('device_name', $asset->device_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="operating_system" class="form-label">Operation System</label>
                    <input type="text" id="operating_system" name="operating_system" class="form-control"
                           maxlength="100" value="{{ old('operating_system', $asset->operating_system) }}">
                </div>

                <div class="col-md-4">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">Pilih Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('category', $asset->category) == $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" id="department" name="department" class="form-control"
                           maxlength="150" value="{{ old('department', $asset->department) }}">
                </div>

                <div class="col-md-4">
                    <label for="floor" class="form-label">Floor</label>
                    <select id="floor" name="floor" class="form-select">
                        <option value="">Pilih Floor</option>
                        @foreach ($floors as $floor)
                            <option value="{{ $floor }}" @selected(old('floor', $asset->floor) == $floor)>{{ $floor }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" class="form-control"
                           maxlength="255" value="{{ old('location', $asset->location) }}">
                </div>

                <div class="col-md-6">
                    <label for="brand" class="form-label">Merk</label>
                    <input type="text" id="brand" name="brand" class="form-control"
                           maxlength="100" value="{{ old('brand', $asset->brand) }}">
                </div>

                <div class="col-md-6">
                    <label for="processor" class="form-label">Processor</label>
                    <input type="text" id="processor" name="processor" class="form-control"
                           maxlength="150" value="{{ old('processor', $asset->processor) }}">
                </div>

                <div class="col-md-3">
                    <label for="ram" class="form-label">RAM</label>
                    <input type="text" id="ram" name="ram" class="form-control"
                           maxlength="50" value="{{ old('ram', $asset->ram) }}" placeholder="Contoh: 8 GB">
                </div>

                <div class="col-md-3">
                    <label for="storage" class="form-label">Storage</label>
                    <input type="text" id="storage" name="storage" class="form-control"
                           maxlength="100" value="{{ old('storage', $asset->storage) }}" placeholder="Contoh: SSD 256 GB">
                </div>

                <div class="col-md-4">
                    <label for="ip_address" class="form-label">IP Address</label>
                    <input type="text" id="ip_address" name="ip_address" class="form-control"
                           value="{{ old('ip_address', $asset->ip_address) }}" placeholder="Contoh: 192.168.12.10">
                </div>

                <div class="col-md-4">
                    <label for="asset_condition" class="form-label">Kondisi</label>
                    <select id="asset_condition" name="asset_condition" class="form-select">
                        <option value="">Pilih Kondisi</option>
                        @foreach ($conditions as $condition)
                            <option value="{{ $condition }}" @selected(old('asset_condition', $asset->asset_condition) == $condition)>{{ $condition }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="replacement_plan" class="form-label">Rencana Penggantian (Bulan/Tahun)</label>
                    <input type="month" id="replacement_plan" name="replacement_plan" class="form-control"
                           value="{{ old('replacement_plan', $asset->replacement_plan_input) }}">
                </div>

                <div class="col-md-6">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $asset->notes) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="recommendation" class="form-label">Rekomendasi</label>
                    <textarea id="recommendation" name="recommendation" class="form-control" rows="3">{{ old('recommendation', $asset->recommendation) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label for="estimated_cost" class="form-label">Estimasi Biaya (Rp)</label>
                    <input type="number" id="estimated_cost" name="estimated_cost" class="form-control"
                           min="0" step="0.01" value="{{ old('estimated_cost', $asset->estimated_cost) }}">
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('assets.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
