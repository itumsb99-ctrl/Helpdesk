@extends('layouts.app')

@section('title', 'Import Data Asset IT')
@section('heading', 'Import Data Asset IT')

@section('content')
<div class="card content-card">
    <div class="card-body">
        <h6 class="fw-bold mb-2">Import Inventaris dari Excel</h6>
        <p class="text-secondary small mb-3">
            Sistem membaca worksheet <strong>Sheet2</strong>. Kode Aset berada di kolom R;
            kolom A sampai Q tetap mengikuti susunan template sebelumnya.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="alert alert-info small">
            Unduh template Excel terlebih dahulu. Jangan mengubah nama worksheet <strong>Sheet2</strong>
            dan susunan kolomnya. Isi data mulai dari baris kedua; kolom No boleh dikosongkan.
        </div>

        <div class="mb-3">
            <a href="{{ route('assets.import.template') }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Download Template Excel
            </a>
        </div>

        <div class="alert alert-warning small">
            Baris tanpa Device Name akan dilewati. Kode Aset yang diisi menjadi identitas tetap
            perangkat. Jika kosong, sistem membuat kode otomatis. Kode duplikat dalam satu file
            akan ditolak. Template lama tanpa kode aset tetap didukung sementara.
        </div>

        <form method="POST" action="{{ route('assets.import.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="file" class="form-label fw-semibold">Pilih file Excel</label>
                <input type="file" name="file" id="file" class="form-control"
                       accept=".xlsx,.xls" required>
                <div class="form-text">Format .xlsx atau .xls, maksimal 10 MB.</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"
                        onclick="return confirm('Lanjutkan import data dari worksheet Sheet2?')">
                    Import Data
                </button>
                <a href="{{ route('assets.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
