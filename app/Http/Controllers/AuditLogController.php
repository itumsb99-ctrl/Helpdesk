<?php

namespace App\Http\Controllers;

use App\Models\TicketHistory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = TicketHistory::with([
            'ticket:id,ticket_number,title',
            'user:id,name,employee_id,role',
        ])->latest();

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->whereHas('ticket', function ($ticket) use ($search) {
                $ticket->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }
        if ($request->filled('event')) $query->where('event', $request->string('event')->toString());
        if ($request->filled('actor')) {
            $actor = $request->string('actor')->toString();
            $query->whereHas('user', fn ($user) => $user->where('name', 'like', "%{$actor}%")
                ->orWhere('employee_id', 'like', "%{$actor}%"));
        }
        if ($request->filled('from')) $query->whereDate('created_at', '>=', $request->input('from'));
        if ($request->filled('to')) $query->whereDate('created_at', '<=', $request->input('to'));

        if ($request->ajax()) {
            return DataTables::eloquent($query)
                ->editColumn('created_at', fn (TicketHistory $history) => $history->created_at?->format('d/m/Y H:i:s') ?? '-')
                ->addColumn('ticket_info', function (TicketHistory $history) {
                    if (!$history->ticket) return '<span class="text-muted">Tiket tidak tersedia</span>';
                    return '<a href="' . route('tickets.show', $history->ticket) . '" class="fw-semibold text-decoration-none">'
                        . e($history->ticket->ticket_number) . '</a><div class="small text-secondary">'
                        . e($history->ticket->title) . '</div>';
                })
                ->editColumn('event', fn (TicketHistory $history) => '<span class="badge text-bg-info">'
                    . e(str_replace('_', ' ', ucfirst($history->event))) . '</span>')
                ->addColumn('actor_info', fn (TicketHistory $history) => '<div class="fw-semibold">'
                    . e($history->user?->name ?? 'Sistem') . '</div><div class="small text-secondary">'
                    . e($history->user?->employee_id ?? ($history->user?->role ?? 'Otomatis')) . '</div>')
                ->addColumn('change_detail', function (TicketHistory $history) {
                    $old = $history->old_value ? '<div><span class="text-secondary">Sebelumnya:</span> ' . e($history->old_value) . '</div>' : '';
                    $new = $history->new_value ? '<div><span class="text-secondary">Menjadi / keterangan:</span> ' . e($history->new_value) . '</div>' : '';
                    return $old . $new ?: '<span class="text-muted">Tidak ada detail tambahan</span>';
                })
                ->rawColumns(['ticket_info', 'event', 'actor_info', 'change_detail'])
                ->toJson();
        }

        return view('audit-logs.index');
    }
}
