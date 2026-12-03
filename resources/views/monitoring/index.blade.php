@extends('layouts.app')

@section('title', 'Monitoring Server')
@section('heading', 'Monitoring Server Rumah Sakit')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <div class="text-secondary small">Pemantauan ketersediaan aplikasi dan kondisi sumber daya server melalui jaringan LAN.</div>
        <div class="small text-secondary">Pemeriksaan terakhir: {{ $checkedAt->format('d/m/Y H:i:s') }}</div>
    </div>
    <a href="{{ route('monitoring.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-arrow-clockwise me-1"></i> Periksa Sekarang
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Online</div>
            <div class="fs-2 fw-bold text-success">{{ $onlineCount }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Gangguan aplikasi</div>
            <div class="fs-2 fw-bold text-warning">{{ $degradedCount }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card stat h-100"><div class="card-body">
            <div class="small text-secondary">Tidak terjangkau</div>
            <div class="fs-2 fw-bold text-danger">{{ $offlineCount }}</div>
        </div></div>
    </div>
</div>

<div class="card content-card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-1">Status Server dan Aplikasi</h6>
                <div class="small text-secondary">Pemeriksaan HTTP dan TCP untuk seluruh target.</div>
            </div>
            <span class="badge text-bg-light border">Total {{ $servers->count() }} target</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr>
                    <th>Server</th><th>Alamat IP</th><th>Layanan</th><th>Status</th><th>Respons</th><th>Detail pemeriksaan</th>
                </tr></thead>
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

<div class="card content-card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-1">Kinerja dan Sumber Daya Server</h6>
                <div class="small text-secondary">CPU, RAM, kapasitas disk, dan uptime dari Windows Exporter / Node Exporter.</div>
            </div>
            <span class="badge text-bg-light border">Data terkini</span>
        </div>

        <div class="row g-3">
            @foreach(['INACBG', 'TILAKA', 'AMATI', 'SIDOKAR'] as $serverName)
                @php($metric = $resourceMetrics[$serverName] ?? null)
                <div class="col-12 col-xl-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-bold">{{ $serverName }}</div>
                                <div class="small text-secondary">
                                    @if($serverName === 'TILAKA')
                                        Linux · 192.168.12.201
                                    @elseif($serverName === 'INACBG')
                                        Windows · 192.168.12.30
                                    @elseif($serverName === 'AMATI')
                                        Windows · 192.168.12.77
                                    @else
                                        Windows · 192.168.12.31
                                    @endif
                                </div>
                            </div>
                            @if($metric && $metric['available'])
                                <span class="badge text-bg-success">METRICS AKTIF</span>
                            @else
                                <span class="badge text-bg-danger">METRICS TIDAK TERSEDIA</span>
                            @endif
                        </div>

                        @if($metric && $metric['available'])
                            <div class="row g-3 mb-3">
                                <div class="col-4">
                                    <div class="small text-secondary">CPU</div>
                                    <div class="fs-5 fw-semibold">
                                        {{ $metric['cpu_percent'] !== null ? $metric['cpu_percent'].'%' : 'Mengumpulkan…' }}
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="small text-secondary">RAM</div>
                                    <div class="fs-5 fw-semibold">
                                        {{ $metric['memory_percent'] !== null ? $metric['memory_percent'].'%' : '—' }}
                                    </div>
                                    @if($metric['memory_total_bytes'])
                                        <div class="small text-secondary">
                                            {{ number_format($metric['memory_used_bytes'] / 1073741824, 1) }} / {{ number_format($metric['memory_total_bytes'] / 1073741824, 1) }} GB
                                        </div>
                                    @endif
                                </div>
                                <div class="col-4">
                                    <div class="small text-secondary">Uptime</div>
                                    <div class="fs-6 fw-semibold">
                                        @if($metric['uptime_seconds'] !== null)
                                            {{ floor($metric['uptime_seconds'] / 86400) }}h {{ floor(($metric['uptime_seconds'] % 86400) / 3600) }}j
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($metric['memory_percent'] !== null)
                                <div class="progress mb-3" style="height: 7px;" role="progressbar" aria-valuenow="{{ $metric['memory_percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-info" style="width: {{ $metric['memory_percent'] }}%"></div>
                                </div>
                            @endif

                            <div class="small fw-semibold mb-2">Penggunaan Disk</div>
                            @forelse($metric['disks'] as $disk)
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between small">
                                        <span>{{ $disk['name'] }}</span>
                                        <span>{{ $disk['percent'] }}%</span>
                                    </div>
                                    <div class="progress" style="height: 7px;" role="progressbar" aria-valuenow="{{ $disk['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar {{ $disk['percent'] >= 85 ? 'bg-danger' : ($disk['percent'] >= 70 ? 'bg-warning' : 'bg-success') }}" style="width: {{ $disk['percent'] }}%"></div>
                                    </div>
                                    <div class="small text-secondary">
                                        {{ number_format($disk['used_bytes'] / 1073741824, 1) }} / {{ number_format($disk['total_bytes'] / 1073741824, 1) }} GB terpakai
                                    </div>
                                </div>
                            @empty
                                <div class="small text-secondary">Data disk belum tersedia.</div>
                            @endforelse
                            @if($metric['cpu_percent'] === null)
                                <div class="small text-secondary mt-2">CPU akan tampil setelah dashboard mengambil sampel berikutnya.</div>
                            @endif
                        @else
                            <div class="small text-danger">{{ $metric['error'] ?? 'Exporter belum dikonfigurasi.' }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="alert alert-info mt-3 mb-0 py-2 small">
            TERA tetap dipantau melalui HTTP karena akses Administrator untuk memasang exporter belum tersedia. Nilai CPU dihitung dari selisih dua sampel; setelah pengambilan pertama, muat ulang dashboard untuk menampilkan persentasenya.
        </div>
    </div>
</div>

<div class="card content-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="fw-bold mb-1">Riwayat Pemeriksaan Terakhir</h6>
                <div class="small text-secondary">20 hasil pemeriksaan terbaru. Riwayat tercatat setiap dashboard diperiksa.</div>
            </div>
            <span class="badge text-bg-light border">{{ $history->count() }} catatan</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr>
                    <th>Waktu</th><th>Server</th><th>Status</th><th>Respons</th><th>Detail</th>
                </tr></thead>
                <tbody>
                @forelse($history as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->checked_at->format('d/m/Y H:i:s') }}</td>
                        <td class="fw-semibold">{{ $log->name }}</td>
                        <td>
                            @if($log->status === 'online')
                                <span class="badge text-bg-success">ONLINE</span>
                            @elseif($log->status === 'degraded')
                                <span class="badge text-bg-warning">GANGGUAN</span>
                            @else
                                <span class="badge text-bg-danger">OFFLINE</span>
                            @endif
                        </td>
                        <td>{{ $log->latency_ms }} ms</td>
                        <td class="small text-secondary">{{ $log->detail }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada riwayat pemeriksaan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
