@extends('layouts.app')

@section('title', 'Monitoring Server')
@section('heading', 'Monitoring Server Rumah Sakit')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <div class="text-secondary small">Pemantauan ketersediaan aplikasi dan layanan server melalui jaringan LAN.</div>
        <div class="small text-secondary">Pemeriksaan terakhir: {{ $checkedAt->format('d/m/Y H:i:s') }}</div>
    </div>
    <a href="{{ route('monitoring.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-arrow-clockwise me-1"></i> Periksa Sekarang
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card stat h-100">
            <div class="card-body">
                <div class="small text-secondary">Online</div>
                <div class="fs-2 fw-bold text-success">{{ $onlineCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card stat h-100">
            <div class="card-body">
                <div class="small text-secondary">Gangguan aplikasi</div>
                <div class="fs-2 fw-bold text-warning">{{ $degradedCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card stat h-100">
            <div class="card-body">
                <div class="small text-secondary">Tidak terjangkau</div>
                <div class="fs-2 fw-bold text-danger">{{ $offlineCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card content-card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-1">Status Server dan Aplikasi</h6>
                <div class="small text-secondary">Tahap awal: pemeriksaan HTTP dan TCP tanpa instalasi agen.</div>
            </div>
            <span class="badge text-bg-light border">Total {{ $servers->count() }} target</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Server</th>
                        <th>Alamat IP</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Respons</th>
                        <th>Detail pemeriksaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($servers as $server)
                        <tr>
                            <td class="fw-semibold">{{ $server['name'] }}</td>
                            <td><code>{{ $server['ip'] }}</code></td>
                            <td>{{ $server['service'] }}</td>
                            <td>
                                @if($server['status'] === 'online')
                                    <span class="badge text-bg-success">ONLINE</span>
                                @elseif($server['status'] === 'degraded')
                                    <span class="badge text-bg-warning">PERLU DIPERIKSA</span>
                                @else
                                    <span class="badge text-bg-danger">OFFLINE / GAGAL</span>
                                @endif
                            </td>
                            <td>{{ $server['latency_ms'] }} ms</td>
                            <td class="small text-secondary">{{ $server['detail'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-info mt-3 mb-0">
    <i class="bi bi-info-circle me-2"></i>
    Dashboard tahap awal hanya menguji respons aplikasi atau port layanan. Data CPU, RAM, kapasitas disk, uptime, dan riwayat gangguan belum dikumpulkan. Data tersebut akan ditambahkan setelah akses monitoring Windows dan Linux dikonfigurasi dengan aman.
</div>
@endsection
