@extends('layouts.app')
@section('title','Daftar Tiket')
@section('heading','Manajemen Tiket')
@section('content')
<div class="card content-card"><div class="card-body">
 <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <form class="d-flex flex-wrap gap-2" method="GET" action="{{ route('tickets.index') }}">
   <input class="form-control" name="q" placeholder="Cari nomor / judul tiket" value="{{ request('q') }}">
   <select class="form-select" name="status"><option value="">Semua status</option>@foreach(['open','assigned','in_progress','pending','resolved','closed'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
   <select class="form-select" name="priority"><option value="">Semua prioritas</option>@foreach(['critical','high','medium','low'] as $p)<option value="{{ $p }}" @selected(request('priority')===$p)>{{ ucfirst($p) }}</option>@endforeach</select>
   <button class="btn btn-outline-primary">Terapkan</button><a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Reset</a>
  </form>
  <a href="{{ route('tickets.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Tiket</a>
 </div>
 <div class="table-responsive"><table id="tickets-table" data-server-side="true" class="table align-middle w-100">
  <thead><tr><th>No. Tiket</th><th>Judul</th><th>Pemohon</th><th>Teknisi</th><th>Prioritas</th><th>Status</th><th>SLA</th><th>Aksi</th></tr></thead><tbody></tbody>
 </table></div>
</div></div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#tickets-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: @json(route('tickets.index')), data: function (d) {
            d.q = @json(request('q'));
            d.status = @json(request('status'));
            d.priority = @json(request('priority'));
        }},
        columns: [
            { data: 'ticket_number', name: 'ticket_number' },
            { data: 'title', name: 'title' },
            { data: 'requester_name', name: 'requester.name' },
            { data: 'technician_name', name: 'technician.name' },
            { data: 'priority', name: 'priority' },
            { data: 'status', name: 'status' },
            { data: 'sla', name: 'sla', searchable: false, orderable: false },
            { data: 'actions', name: 'actions', searchable: false, orderable: false }
        ],
        order: [[0, 'desc']]
    });
});
</script>
@endpush
