<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketAttachmentController;
use App\Http\Controllers\TicketReportController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ServerMonitoringController;
use App\Http\Controllers\AssetController;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/notifications/mark-as-read', function (\Illuminate\Http\Request $request) {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['unread_count' => 0]);
    })->name('notifications.mark-as-read');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('tickets', TicketController::class)->only(['index','create','store','show']);
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])->middleware('role:admin')->name('tickets.assign');
    Route::post('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->middleware('role:admin,teknisi')->name('tickets.status');
    Route::post('/tickets/{ticket}/comments', [TicketController::class, 'comment'])->name('tickets.comments');

    Route::middleware('role:admin')->group(function () {
        Route::get('/monitoring', ServerMonitoringController::class)->name('monitoring.index');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::resource('users', UserController::class)->only(['index','create','store','edit','update']);
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::resource('categories', CategoryController::class)->except(['show','destroy']);
        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
        Route::resource('units', UnitController::class)->except(['show','destroy']);
        Route::patch('/units/{unit}/toggle', [UnitController::class, 'toggle'])->name('units.toggle');
        Route::get('/assets/dashboard', [AssetController::class, 'dashboard'])->name('assets.dashboard');
        Route::get('/assets/export', [AssetController::class, 'export'])->name('assets.export');
        Route::get('/assets/import', [AssetController::class, 'importForm'])->name('assets.import.form');
        Route::get('/assets/import/template', [AssetController::class, 'downloadTemplate'])->name('assets.import.template');
        Route::post('/assets/import', [AssetController::class, 'import'])->name('assets.import.store');
        Route::resource('assets', AssetController::class)->except(['show']);
        Route::prefix('reports/tickets')->name('reports.tickets.')->group(function () {
            Route::get('/', [TicketReportController::class, 'index'])->name('index');
            Route::get('/excel', [TicketReportController::class, 'excel'])->name('excel');
            Route::get('/pdf', [TicketReportController::class, 'pdf'])->name('pdf');
        });
    });

    Route::post('/tickets/{ticket}/attachments', [TicketAttachmentController::class, 'store'])->name('tickets.attachments.store');
    Route::get('/attachments/{attachment}/download', [TicketAttachmentController::class, 'download'])->name('attachments.download');
    Route::delete('/attachments/{attachment}', [TicketAttachmentController::class, 'destroy'])->name('attachments.destroy');
});
