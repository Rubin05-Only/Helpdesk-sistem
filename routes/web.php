<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Shared / Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/tickets/{ticket_no}', [TicketController::class, 'show'])->name('tickets.show');
});

// User Routes
Route::middleware(['auth', 'role:USER'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function() { return view('user.dashboard'); })->name('dashboard');
    Route::get('/tickets', [TicketController::class, 'userIndex'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
});

// IT Support Routes
Route::middleware(['auth', 'role:IT_SUPPORT'])->prefix('support')->name('support.')->group(function () {
    Route::get('/dashboard', function() { return view('support.dashboard'); })->name('dashboard');
    Route::get('/tickets', [TicketController::class, 'supportIndex'])->name('tickets.index');
    Route::post('/tickets/{id}/take', [TicketController::class, 'takeTicket'])->name('tickets.take');
    Route::post('/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.update_status');
});

// Admin Routes
Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.update_role');
    Route::post('/users/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('users.toggle_status');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    
    // Admins can also manage tickets like support
    Route::get('/tickets', [TicketController::class, 'supportIndex'])->name('tickets.index');
    Route::post('/tickets/{id}/take', [TicketController::class, 'takeTicket'])->name('tickets.take');
    Route::post('/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.update_status');
});
