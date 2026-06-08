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
    Route::view('/documents', 'placeholder', ['title' => 'Documents'])->name('documents.index');
    Route::view('/vehicles', 'placeholder', ['title' => 'Vehicles'])->name('vehicles.index');
    Route::view('/bookings', 'placeholder', ['title' => 'Bookings'])->name('bookings.index');
    Route::view('/agreements', 'placeholder', ['title' => 'Agreements'])->name('agreements.index');
    Route::view('/assignments', 'placeholder', ['title' => 'Assignments'])->name('assignments.index');
    Route::view('/reports', 'placeholder', ['title' => 'Reports'])->name('reports.index');
    Route::view('/notifications', 'placeholder', ['title' => 'Notifications'])->name('notifications.index');
    Route::view('/settings', 'settings.company', ['title' => 'Settings'])->name('settings.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
