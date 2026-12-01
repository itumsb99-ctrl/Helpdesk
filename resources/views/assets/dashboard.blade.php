@extends('layouts.app')

@section('title', 'Dashboard Asset IT')
@section('heading', 'Dashboard Asset IT')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h6 class="fw-bold mb-1">Ringkasan Inventaris Perangkat IT</h6>
        <div class="small text-secondary">Data dihitung otomatis dari seluruh inventaris yang tersimpan.</div>
    </div>
    <a href="{{ route('assets.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-list-ul me-1"></i> Daftar Asset
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Total Perangkat</div>
            <div class="fs-2 fw-bold">{{ number_format($totalAssets, 0, ',', '.') }}</div>
            <div class="small text-secondary"><i class="bi bi-pc-display me-1"></i>Seluruh asset IT</div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Jenis Category</div>
            <div class="fs-2 fw-bold">{{ number_format($totalCategories, 0, ',', '.') }}</div>
            <div class="small text-secondary"><i class="bi bi-tags me-1"></i>Kategori perangkat</div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Jumlah Floor</div>
            <div class="fs-2 fw-bold">{{ number_format($totalFloors, 0, ',', '.') }}</div>
            <div class="small text-secondary"><i class="bi bi-building me-1"></i>Lantai terdata</div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Total Estimasi Biaya</div>
            <div class="fs-4 fw-bold">Rp {{ number_format((float) $totalEstimatedCost, 0, ',', '.') }}</div>
            <div class="small text-secondary"><i class="bi bi-cash-coin me-1"></i>Akumulasi kolom estimasi biaya</div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card content-card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Perangkat Berdasarkan Category</h6>
            @forelse($categoryStats as $item)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span>{{ $item->category }}</span><span class="badge text-bg-light border">{{ number_format($item->total, 0, ',', '.') }} perangkat</span>
                </div>
            @empty
                <div class="text-secondary small">Belum ada data kategori.</div>
            @endforelse
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card content-card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Kondisi Perangkat</h6>
            @forelse($conditionStats as $item)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span>{{ $item->asset_condition }}</span><span class="badge text-bg-light border">{{ number_format($item->total, 0, ',', '.') }} perangkat</span>
                </div>
            @empty
                <div class="text-secondary small">Belum ada data kondisi.</div>
            @endforelse
        </div></div>
    </div>
    <div class="col-12">
        <div class="card content-card"><div class="card-body">
            <h6 class="fw-bold mb-3">Perangkat Berdasarkan Floor</h6>
            <div class="row g-2">
                @forelse($floorStats as $item)
                    <div class="col-sm-6 col-md-4 col-xl-3">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="small text-secondary">{{ $item->floor }}</div>
                            <div class="fs-4 fw-bold">{{ number_format($item->total, 0, ',', '.') }}</div>
                            <div class="small text-secondary">perangkat</div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-secondary small">Belum ada data floor.</div>
                @endforelse
            </div>
        </div></div>
    </div>
</div>
@endsection
