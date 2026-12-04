@extends('layouts.app')
@section('title', 'Riwayat Aktivitas')
@section('heading', 'Riwayat Aktivitas')
@section('content')
<div class="card content-card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Nomor / judul tiket</label>
                <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="HD-... atau kata kunci">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Jenis aktivitas</label>
                <select name="event" class="form-select">
                    <option value="">Semua aktivitas</option>
                    @foreach(['created'=>'Tiket dibuat','assigned'=>'Penugasan teknisi','status'=>'Perubahan status','comment'=>'Komentar','attachment_uploaded'=>'Lampiran diunggah','attachment_deleted'=>'Lampiran dihapus','sla_escalated'=>'Eskalasi SLA'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('event') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Pelaku</label>
                <input type="text" name="actor" class="form-control" value="{{ request('actor') }}" placeholder="Nama / SBA">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari tanggal</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai tanggal</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-1 d-grid">
                <button class="btn btn-primary"><i class="bi bi-search"></i></button>
            </div>
            <div class="col-12">
                <a href="{{ route('audit-logs.index') }}" class="small text-decoration-none">Reset filter</a>
            </div>
        </form>
    </div>
</div>

<div class="card content-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Catatan aktivitas sistem</h6>
            <span class="small text-secondary">Pencarian dan pagination diproses server</span>
        </div>
        <div class="table-responsive">
            <table id="audit-logs-table" data-server-side="true" class="table table-hover align-middle w-100">
                <thead><tr><th>Waktu</th><th>Tiket</th><th>Aktivitas</th><th>Pelaku</th><th>Detail perubahan</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
</div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#audit-logs-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: @json(route('audit-logs.index')), data: function (d) {
            d.q = @json(request('q'));
            d.event = @json(request('event'));
            d.actor = @json(request('actor'));
            d.from = @json(request('from'));
            d.to = @json(request('to'));
        }},
        columns: [
            { data: 'created_at', name: 'created_at' },
            { data: 'ticket_info', name: 'ticket.ticket_number', searchable: false, orderable: false },
            { data: 'event', name: 'event' },
            { data: 'actor_info', name: 'user.name', searchable: false, orderable: false },
            { data: 'change_detail', name: 'new_value', searchable: false, orderable: false }
        ],
        order: [[0, 'desc']]
    });
});
</script>
@endpush
