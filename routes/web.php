<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExcelImportController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketResolutionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/laptops', [LaptopController::class, 'index'])->middleware('permission:view laptops')->name('laptops.index');
    Route::get('/laptops/{laptop}', [LaptopController::class, 'show'])->middleware('permission:view laptops')->name('laptops.show');
    Route::post('/laptops', [LaptopController::class, 'store'])->middleware('permission:create laptops')->name('laptops.store');
    Route::put('/laptops/{laptop}', [LaptopController::class, 'update'])->middleware('permission:update laptops')->name('laptops.update');

    Route::post('/laptops/{laptop}/assign', [AssignmentController::class, 'assign'])->middleware('permission:assign laptops')->name('assignments.assign');
    Route::post('/assignments/{assignment}/return', [AssignmentController::class, 'return'])->middleware('permission:assign laptops')->name('assignments.return');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets', [TicketController::class, 'store'])->middleware('permission:raise tickets')->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/resolve', [TicketResolutionController::class, 'store'])->middleware('permission:resolve tickets')->name('tickets.resolve');
    Route::post('/tickets/{ticket}/start', [TicketController::class, 'start'])->middleware('permission:resolve tickets')->name('tickets.start');

    Route::get('/my-laptop', [LaptopController::class, 'myLaptop'])->middleware('role:User')->name('my-laptop');
    Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:view reports')->name('reports.index');

    Route::get('/imports/laptops', [ExcelImportController::class, 'create'])->middleware('permission:import laptops')->name('imports.laptops');
    Route::post('/imports/laptops', [ExcelImportController::class, 'store'])->middleware('permission:import laptops')->name('imports.laptops.store');
    Route::get('/exports/laptops', [ExcelImportController::class, 'export'])->middleware('permission:export laptops')->name('exports.laptops');

    Route::resource('/users', UserController::class)->except(['show', 'create', 'edit'])->middleware('permission:manage users');
});
