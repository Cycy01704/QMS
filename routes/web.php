<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\WindowController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboardController;
use App\Http\Controllers\Kiosk\KioskController;
use App\Http\Controllers\Display\DisplayController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ── Public Routes ──────────────────────────────────

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'operator' => redirect()->route('operator.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// ── Kiosk (No auth required) ──────────────────────

Route::prefix('kiosk')->name('kiosk.')->group(function () {
    Route::get('/', [KioskController::class, 'index'])->name('index');
    Route::get('/welcome', [KioskController::class, 'welcome'])->name('welcome');
    Route::post('/ticket', [KioskController::class, 'store'])->name('store');
    Route::get('/print/{queue}', [KioskController::class, 'print'])->name('print');
});

// ── Public Display (No auth required) ─────────────

Route::get('/display', [DisplayController::class, 'index'])->name('display');
Route::get('/display/data', [DisplayController::class, 'data'])->name('display.data');

// ── Admin Routes ──────────────────────────────────

Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('transactions', TransactionController::class);
    Route::resource('windows', WindowController::class);
    Route::resource('users', UserController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('/audit-logs', [App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit-logs.index');
});

// ── Operator Routes ───────────────────────────────

Route::prefix('operator')->middleware(['auth', 'role:operator'])->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorDashboardController::class, 'index'])->name('dashboard');
    Route::post('/call-next', [OperatorDashboardController::class, 'callNext'])->name('call-next');
    Route::post('/recall', [OperatorDashboardController::class, 'recall'])->name('recall');
    Route::post('/skip/{queue}', [OperatorDashboardController::class, 'skip'])->name('skip');
    Route::post('/complete/{queue}', [OperatorDashboardController::class, 'complete'])->name('complete');
    Route::post('/transfer/{queue}', [OperatorDashboardController::class, 'transfer'])->name('transfer');
    Route::post('/cancel/{queue}', [OperatorDashboardController::class, 'cancel'])->name('cancel');
});

// ── Profile Routes ────────────────────────────────

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
