<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    Route::resource('branches', \App\Http\Controllers\Admin\BranchController::class)->except(['show', 'destroy']);
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)->except(['destroy']);
    Route::resource('vehicles', \App\Http\Controllers\Admin\VehicleController::class)->except(['destroy']);
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class)->except(['destroy']);
    Route::patch('documents/{document}/verify', [\App\Http\Controllers\Admin\CustomerDocumentController::class, 'verify'])->name('documents.verify');
    Route::patch('documents/{document}/reject', [\App\Http\Controllers\Admin\CustomerDocumentController::class, 'reject'])->name('documents.reject');
    Route::resource('documents', \App\Http\Controllers\Admin\CustomerDocumentController::class)->only(['index', 'create', 'store', 'show']);
    
    Route::patch('agreements/{agreement}/approve', [\App\Http\Controllers\Admin\AgreementController::class, 'approve'])->name('agreements.approve');
    Route::patch('agreements/{agreement}/reject', [\App\Http\Controllers\Admin\AgreementController::class, 'reject'])->name('agreements.reject');
    Route::resource('agreements', \App\Http\Controllers\Admin\AgreementController::class)->only(['index', 'create', 'store', 'show']);
    
    Route::resource('assignments', \App\Http\Controllers\Admin\VehicleAssignmentController::class)->only(['index', 'create', 'store', 'show']);
    
    // Reports
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/bookings', [\App\Http\Controllers\Admin\ReportController::class, 'bookings'])->name('reports.bookings');
    Route::get('reports/bookings/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportBookings'])->name('reports.bookings.export');
    Route::get('reports/revenue', [\App\Http\Controllers\Admin\ReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('reports/revenue/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportRevenue'])->name('reports.revenue.export');
    Route::get('reports/utilization', [\App\Http\Controllers\Admin\ReportController::class, 'utilization'])->name('reports.utilization');
    Route::get('reports/utilization/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportUtilization'])->name('reports.utilization.export');

    Route::get('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('notifications/{notification}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    
    Route::view('/settings', 'settings.company', ['title' => 'Settings'])->name('settings.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
