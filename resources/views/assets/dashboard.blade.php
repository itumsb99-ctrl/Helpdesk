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
            @if($categoryStats->isNotEmpty())
                <div style="height:320px"><canvas id="categoryChart" aria-label="Grafik jumlah perangkat berdasarkan kategori"></canvas></div>
            @else
                <div class="text-secondary small">Belum ada data kategori.</div>
            @endif
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card content-card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Komposisi Kondisi Perangkat</h6>
            @if($conditionStats->isNotEmpty())
                <div style="height:320px"><canvas id="conditionChart" aria-label="Grafik kondisi perangkat"></canvas></div>
            @else
                <div class="text-secondary small">Belum ada data kondisi.</div>
            @endif
        </div></div>
    </div>
    <div class="col-12">
        <div class="card content-card"><div class="card-body">
            <h6 class="fw-bold mb-3">Perangkat Berdasarkan Floor</h6>
            @if($floorStats->isNotEmpty())
                <div style="height:340px"><canvas id="floorChart" aria-label="Grafik jumlah perangkat berdasarkan lantai"></canvas></div>
            @else
                <div class="text-secondary small">Belum ada data floor.</div>
            @endif
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryLabels = @json($categoryStats->pluck('category')->values());
    const categoryValues = @json($categoryStats->pluck('total')->map(fn ($value) => (int) $value)->values());
    const conditionLabels = @json($conditionStats->pluck('asset_condition')->values());
    const conditionValues = @json($conditionStats->pluck('total')->map(fn ($value) => (int) $value)->values());
    const floorLabels = @json($floorStats->pluck('floor')->values());
    const floorValues = @json($floorStats->pluck('total')->map(fn ($value) => (int) $value)->values());

    // Warna berbeda untuk setiap kategori dan lantai.
    const chartPalette = [
        '#FBD1CA', // Merah muda
        '#FACBAD', // Oranye
        '#FBE6A3', // Kuning
        '#D4ECBE', // Hijau
        '#C2E1F5', // Biru
        '#C7DBE1', // Biru keabu-abuan
        '#E4D0F1'  // Ungu
    ];
    const categoryColors = categoryLabels.map((_, index) => chartPalette[index % chartPalette.length]);
    const floorColors = floorLabels.map((_, index) => chartPalette[(index + 3) % chartPalette.length]);

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    };

    const categoryCanvas = document.getElementById('categoryChart');
    if (categoryCanvas) {
        new Chart(categoryCanvas, {
            type: 'bar',
            data: { labels: categoryLabels, datasets: [{ label: 'Jumlah perangkat', data: categoryValues, backgroundColor: categoryColors, borderColor: categoryColors, borderWidth: 1, borderRadius: 6 }] },
            options: { ...commonOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }

    const conditionCanvas = document.getElementById('conditionChart');
    if (conditionCanvas) {
        new Chart(conditionCanvas, {
            type: 'doughnut',
            data: { labels: conditionLabels, datasets: [{ label: 'Jumlah perangkat', data: conditionValues, borderWidth: 1 }] },
            options: { ...commonOptions, plugins: { ...commonOptions.plugins, legend: { position: 'right' } } }
        });
    }

    const floorCanvas = document.getElementById('floorChart');
    if (floorCanvas) {
        new Chart(floorCanvas, {
            type: 'bar',
            data: { labels: floorLabels, datasets: [{ label: 'Jumlah perangkat', data: floorValues, backgroundColor: floorColors, borderColor: floorColors, borderWidth: 1, borderRadius: 6 }] },
            options: { ...commonOptions, indexAxis: 'y', scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
});
</script>
@endpush
