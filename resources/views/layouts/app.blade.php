<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Helpdesk') - Rumah Sakit UniMedika Setu Bekasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
:root{--uni-navy:#162742;--uni-navy-deep:#102039;--uni-teal:#2b9c91;--uni-teal-dark:#197d77;--uni-bg:#eef3f7;--uni-border:#d5e0e9;--uni-text:#172943;--uni-muted:#657991;--bs-primary:#2b9c91;--bs-primary-rgb:43,156,145;--bs-link-color:#197d77;--bs-link-hover-color:#145f5b;--bs-body-color:var(--uni-text);--bs-body-bg:var(--uni-bg)}
body{background:var(--uni-bg);color:var(--uni-text)}a{color:var(--bs-link-color)}a:hover{color:var(--bs-link-hover-color)}
.sidebar{width:270px;min-height:100vh;background:var(--uni-navy);color:#fff;border-right:1px solid rgba(255,255,255,.08)}
.sidebar .offcanvas-body{color:#fff}
.sidebar a{display:block;color:#dce6f1;text-decoration:none;padding:11px 14px;border-radius:8px;margin:3px 0;border-left:3px solid transparent;transition:background .15s,color .15s}
.sidebar a:hover,.sidebar a:focus-visible{background:rgba(255,255,255,.10);color:#fff}
.sidebar a.active{background:rgba(43,156,145,.20);border-left-color:var(--uni-teal);color:#fff;font-weight:600}
.brand{font-weight:800;letter-spacing:.3px}.brand-logo{width:54px;height:54px;object-fit:contain;background:#fff;border-radius:10px;padding:4px}.brand-subtitle{font-size:.75rem;line-height:1.35;color:#c5d5e5}
.main{min-width:0;color:var(--uni-text)}.stat,.content-card,.card{border:1px solid var(--uni-border);border-radius:12px;box-shadow:0 2px 8px rgba(22,39,66,.055)}.stat{border-top:3px solid var(--uni-teal)}
.table{--bs-table-color:var(--uni-text);--bs-table-bg:transparent}.table thead th{font-size:.82rem;color:#405773;background:#e8eef4;border-bottom-color:var(--uni-border);white-space:nowrap}.table td{border-color:#e5ebf1}.table-hover tbody tr:hover{--bs-table-bg:#f3f7fa}
.btn-primary{--bs-btn-bg:var(--uni-teal);--bs-btn-border-color:var(--uni-teal);--bs-btn-hover-bg:var(--uni-teal-dark);--bs-btn-hover-border-color:var(--uni-teal-dark);--bs-btn-active-bg:#146b66;--bs-btn-active-border-color:#146b66;--bs-btn-color:#fff;--bs-btn-hover-color:#fff}
.btn-outline-primary{--bs-btn-color:var(--uni-teal-dark);--bs-btn-border-color:var(--uni-teal);--bs-btn-hover-bg:var(--uni-teal);--bs-btn-hover-border-color:var(--uni-teal);--bs-btn-hover-color:#fff}
.btn-light{--bs-btn-bg:#f3f6f9;--bs-btn-border-color:var(--uni-border);--bs-btn-color:var(--uni-navy)}.text-primary{color:var(--uni-teal-dark)!important}.bg-primary{background-color:var(--uni-teal)!important}
.form-control,.form-select{border-color:#cbd7e3;color:var(--uni-text);background-color:#fff}.form-control:focus,.form-select:focus{border-color:var(--uni-teal);box-shadow:0 0 0 .2rem rgba(43,156,145,.18)}.form-check-input:checked{background-color:var(--uni-teal);border-color:var(--uni-teal)}
.page-link{color:var(--uni-teal-dark)}.active>.page-link,.page-link.active{background-color:var(--uni-teal);border-color:var(--uni-teal)}.dropdown-menu{border-color:var(--uni-border);box-shadow:0 8px 24px rgba(22,39,66,.12)}.dropdown-item:active{background-color:var(--uni-teal)}
.alert-success{--bs-alert-bg:#e5f3ee;--bs-alert-border-color:#b9dfd2;--bs-alert-color:#205c50}.alert-info{--bs-alert-bg:#e9f1f7;--bs-alert-border-color:#c9d9e7;--bs-alert-color:#294966}.border-primary{border-color:var(--uni-teal)!important}
@media(max-width:767.98px){
    .app-shell{display:block!important;overflow-x:hidden}
    .sidebar{--bs-offcanvas-width:280px;width:280px;min-height:100vh;overflow-y:auto}
    .sidebar .navlinks{display:block}
    .sidebar .navlinks a{white-space:normal;padding:12px 14px;margin:4px 0}
    .main{width:100%;min-width:0;padding:14px!important}
    .main h4{font-size:1.15rem;line-height:1.4}
    .main .table-responsive{-webkit-overflow-scrolling:touch}
    .main .card-body{padding:14px}
    .main .card-body > .d-flex.gap-2{flex-wrap:wrap}
    .main .card-body form.d-flex .form-control,.main .card-body form.d-flex .form-select{flex:1 1 145px;min-width:0}
    .main .btn{min-height:38px}
    .main .form-control,.main .form-select{min-height:44px}
    .main .dropdown-menu{max-width:calc(100vw - 24px)}
    .main canvas{max-width:100%}
}
@media(max-width:400px){
    .main{padding:10px!important}
    .main .stat .card-body{padding:12px}
    .main .stat .fs-2{font-size:1.5rem!important}
    .main .badge{white-space:normal}
}

/* Paksa warna sidebar konsisten; Bootstrap offcanvas-md dapat menimpa background */
.sidebar,
.sidebar.offcanvas-md,
.sidebar.offcanvas-start{
    --bs-offcanvas-bg:var(--uni-navy);
    --bs-offcanvas-color:#fff;
    background-color:var(--uni-navy)!important;
    color:#fff!important;
}
.sidebar .offcanvas-body,
.sidebar .offcanvas-header,
.sidebar .brand,
.sidebar .brand-subtitle,
.sidebar .small,
.sidebar .fw-semibold{color:#fff}
.sidebar .brand-subtitle,
.sidebar .text-white-50{color:#c5d5e5!important}
.sidebar .navlinks a{color:#dce6f1!important}
.sidebar .navlinks a:hover,
.sidebar .navlinks a:focus-visible{background:rgba(255,255,255,.12)!important;color:#fff!important}
.sidebar .navlinks a.active{background:rgba(43,156,145,.28)!important;border-left-color:var(--uni-teal)!important;color:#fff!important}
.sidebar .border-top{border-color:rgba(255,255,255,.25)!important}
/* Layout stabil untuk desktop, tablet, dan ponsel */
*,*::before,*::after{box-sizing:border-box}
html,body{width:100%;max-width:100%;min-height:100%;margin:0}
body{overflow-x:hidden}
.app-shell{display:flex;align-items:stretch;width:100%;max-width:100%;min-height:100vh;overflow-x:clip}
.app-shell>.sidebar{flex:0 0 270px;width:270px;max-width:270px;min-width:270px;min-height:100vh}
.app-shell>.main{flex:1 1 0%;width:calc(100% - 270px);max-width:calc(100% - 270px);min-width:0;overflow-x:hidden}
.main>*{min-width:0;max-width:100%}
.main .row{--bs-gutter-x:1.25rem}
.main [class*="col-"]{min-width:0}
.main .table-responsive{display:block;width:100%;max-width:100%;overflow-x:auto;overscroll-behavior-x:contain}
.main table{max-width:100%}
.main img,.main canvas,.main svg{max-width:100%;height:auto}
.main .card,.main .content-card,.main .stat{min-width:0;max-width:100%}
.main .card-header,.main .card-body,.main .card-footer{min-width:0}
.main .form-control,.main .form-select{max-width:100%;min-width:0}
.main .btn-group{flex-wrap:wrap}
.main pre,.main code{overflow-wrap:anywhere;white-space:pre-wrap}
@media(min-width:768px){
    .app-shell{display:flex!important;flex-direction:row!important}
    .app-shell>.sidebar{position:relative!important;transform:none!important;visibility:visible!important}
    .app-shell>.sidebar .offcanvas-body{display:block!important}
    .app-shell>.main{padding:24px!important}
}
@media(min-width:768px) and (max-width:1100px){
    .app-shell>.sidebar{flex-basis:235px;width:235px;max-width:235px;min-width:235px}
    .app-shell>.main{width:calc(100% - 235px);max-width:calc(100% - 235px);padding:18px!important}
}
@media(max-width:767.98px){
    .app-shell{display:block!important;width:100%;overflow-x:hidden}
    .app-shell>.sidebar{position:fixed;top:0;bottom:0;left:0;flex:none;width:280px;max-width:min(280px,85vw);min-width:0;min-height:100vh;z-index:1055}
    .app-shell>.main{display:block;width:100%;max-width:100%;padding:14px!important;overflow-x:hidden}
    .main .row{--bs-gutter-x:1rem}
    .main .table-responsive{margin-bottom:.75rem}
    .main .d-flex.justify-content-between{flex-wrap:wrap}
    .main .dropdown-menu{max-width:calc(100vw - 24px)}
}
@media(max-width:400px){
    .app-shell>.main{padding:10px!important}
}

</style>
</head><body>
@if(auth()->check())
<div class="d-flex app-shell">
<aside class="sidebar offcanvas-md offcanvas-start p-3" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
<div class="offcanvas-header d-md-none px-0 pt-0">
    <h5 class="offcanvas-title text-white mb-0" id="appSidebarLabel">Menu Helpdesk</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup menu"></button>
</div>
<div class="offcanvas-body p-0">
<div class="d-flex align-items-center gap-2 mb-2"><img src="{{ asset('images/unimedika-logo.png') }}" alt="Logo Rumah Sakit UniMedika" class="brand-logo"><div><div class="brand fs-6">UNIMEDIKA</div><div class="brand-subtitle">IT Helpdesk<br>Setu Bekasi</div></div></div><div class="small text-white-50 mb-4">Rumah Sakit UniMedika Setu Bekasi</div>
<div class="small text-uppercase text-white-50 mb-2">Menu Utama</div><nav class="navlinks">
<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')?'active':'' }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
<a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*')?'active':'' }}"><i class="bi bi-ticket-detailed me-2"></i>Tiket</a>
@if(auth()->user()->role==='admin')<a href="{{ route('monitoring.index') }}" class="{{ request()->routeIs('monitoring.*')?'active':'' }}"><i class="bi bi-hdd-network me-2"></i>Monitoring Server</a>@endif
@if(auth()->user()->role==='admin')<a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*')?'active':'' }}"><i class="bi bi-people me-2"></i>Pengguna</a>@endif
@if(auth()->user()->role==='admin')
<a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*')?'active':'' }}"><i class="bi bi-tags me-2"></i>Kategori</a>
<a href="{{ route('units.index') }}" class="{{ request()->routeIs('units.*')?'active':'' }}"><i class="bi bi-hospital me-2"></i>Unit Rumah Sakit</a>
<a href="{{ route('assets.dashboard') }}" class="{{ request()->routeIs('assets.dashboard')?'active':'' }}"><i class="bi bi-pc-display me-2"></i>Dashboard Asset IT</a>
<a href="{{ route('assets.index') }}" class="{{ request()->routeIs('assets.index', 'assets.create', 'assets.edit')?'active':'' }}"><i class="bi bi-hdd-stack me-2"></i>Data Asset IT</a>
<a href="{{ route('reports.tickets.index') }}" class="{{ request()->routeIs('reports.tickets.*')?'active':'' }}"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Tiket</a>
<a href="{{ route('audit-logs.index') }}" class="{{ request()->routeIs('audit-logs.*')?'active':'' }}"><i class="bi bi-clock-history me-2"></i>Riwayat Aktivitas</a>
@endif</nav><div class="mt-4 pt-3 border-top border-secondary small text-white-50">Login sebagai</div><div class="fw-semibold">{{ auth()->user()->name }}</div><div class="small text-white-50 text-capitalize mb-3">{{ auth()->user()->role }}</div>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></form>
</div>
</aside><main class="main flex-grow-1 p-3 p-lg-4">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
<div class="d-flex align-items-center gap-2 min-w-0">
<button class="btn btn-light border d-md-none flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu">
    <i class="bi bi-list fs-4"></i>
</button>
<div><div class="text-secondary small">Rumah Sakit UniMedika Setu Bekasi · Sistem Layanan Teknologi Informasi</div><h4 class="mb-0 fw-bold">@yield('heading','Dashboard')</h4></div></div>
<div class="d-flex align-items-center gap-2 flex-shrink-0"><div class="dropdown"><button id="notificationDropdown" class="btn btn-light border position-relative" data-bs-toggle="dropdown" title="Notifikasi" aria-label="Notifikasi"><i class="bi bi-bell"></i>@if(auth()->user()->unreadNotifications()->count())<span id="unreadNotificationCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger">{{ auth()->user()->unreadNotifications()->count() }}</span>@endif</button>
<div class="dropdown-menu dropdown-menu-end p-2 shadow" style="width:min(360px,90vw)"><div class="fw-semibold px-2 py-1">Notifikasi SLA terbaru</div>
@forelse(auth()->user()->notifications()->latest()->limit(5)->get() as $notification)<a class="dropdown-item rounded py-2 {{ $notification->read_at ? '' : 'bg-light' }}" href="{{ $notification->data['url'] ?? route('dashboard') }}"><div class="fw-semibold small">{{ $notification->data['title'] ?? 'Notifikasi' }}</div><div class="small text-secondary text-wrap">{{ $notification->data['message'] ?? '' }}</div><div class="small text-muted">{{ $notification->created_at->diffForHumans() }}</div></a>
@empty<div class="small text-secondary px-2 py-3">Belum ada notifikasi.</div>@endforelse</div></div><span class="badge text-bg-light border p-2">{{ now()->translatedFormat('d M Y') }}</span></div></div>
@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</main></div>
@else @yield('guest') @endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (!window.jQuery || !jQuery.fn.DataTable) return;
    jQuery.extend(true, jQuery.fn.dataTable.defaults, {
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            decimal: ",", emptyTable: "Tidak ada data tersedia", info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data", infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data", loadingRecords: "Memuat...", processing: "Memproses...",
            search: "Cari:", zeroRecords: "Data tidak ditemukan",
            paginate: { first: "Pertama", last: "Terakhir", next: "Berikutnya", previous: "Sebelumnya" }
        }
    });
    jQuery("main.main table").each(function () {
        const table = jQuery(this);
        if (table.find("thead th").length === 0 || table.closest(".dataTables_wrapper").length || table.is("[data-server-side=\"true\"]")) return;
        // Keep Laravel pagination in control until that table is wired to server-side DataTables.
        if (table.closest(".card-body").find("nav[aria-label*=Pagination], .pagination").length) return;
        if (table.find("tbody tr").length === 1 && table.find("tbody td[colspan]").length) return;
        if (table.find("thead th").length !== table.find("tbody tr:first td").length && table.find("tbody tr").length) return;
        table.DataTable({
            pageLength: 10,
            lengthMenu: [ [10, 25, 50, 100], [10, 25, 50, 100] ],
            ordering: true,
            searching: true,
            info: true,
            autoWidth: false,
            scrollX: true,
            language: {
                decimal: ",", emptyTable: "Tidak ada data tersedia", info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data", infoFiltered: "(disaring dari _MAX_ total data)",
                lengthMenu: "Tampilkan _MENU_ data", loadingRecords: "Memuat...", processing: "Memproses...",
                search: "Cari:", zeroRecords: "Data tidak ditemukan", paginate: { first: "Pertama", last: "Terakhir", next: "Berikutnya", previous: "Sebelumnya" }
            }
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const notificationButton = document.getElementById('notificationDropdown');

    if (!notificationButton) return;

    notificationButton.addEventListener('shown.bs.dropdown', async function () {
        const badge = document.getElementById('unreadNotificationCount');

        if (!badge) return;

        try {
            const response = await fetch(@json(route('notifications.mark-as-read')), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return;

            const result = await response.json();

            if (result.unread_count === 0) {
                badge.remove();
            }
        } catch (error) {
            console.error('Gagal memperbarui status notifikasi:', error);
        }
    });
});
</script>
@stack('scripts')
</body></html>