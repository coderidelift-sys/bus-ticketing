<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Public dashboard - will redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect('/admin/dashboard');
    } elseif ($user->isOwner()) {
        return redirect('/owner/dashboard');
    } else {
        return view('dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Terminal Management
    Route::resource('terminals', \App\Http\Controllers\Admin\TerminalController::class);
    
    // Armada Management  
    Route::resource('armadas', \App\Http\Controllers\Admin\ArmadaController::class);
    
    // Route Management
    Route::resource('routes', \App\Http\Controllers\Admin\RouteController::class);
    
    // Schedule Management
    Route::resource('schedules', \App\Http\Controllers\Admin\ScheduleController::class);
    
    // Booking Management
    Route::get('bookings', [\App\Http\Controllers\Admin\BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [\App\Http\Controllers\Admin\BookingManagementController::class, 'show'])->name('bookings.show');
    
    // Payment Verification
    Route::get('payments/verification', [\App\Http\Controllers\Admin\PaymentVerificationController::class, 'index'])->name('payments.verification');
    Route::post('payments/{payment}/verify', [\App\Http\Controllers\Admin\PaymentVerificationController::class, 'verify'])->name('payments.verify');
    Route::post('payments/{payment}/reject', [\App\Http\Controllers\Admin\PaymentVerificationController::class, 'reject'])->name('payments.reject');
    
    // Cancellation Management
    Route::get('cancellations', [\App\Http\Controllers\Admin\CancellationManagementController::class, 'index'])->name('cancellations.index');
    Route::post('cancellations/{cancellation}/approve', [\App\Http\Controllers\Admin\CancellationManagementController::class, 'approve'])->name('cancellations.approve');
    Route::post('cancellations/{cancellation}/reject', [\App\Http\Controllers\Admin\CancellationManagementController::class, 'reject'])->name('cancellations.reject');
    
    // Reschedule Management
    Route::get('reschedules', [\App\Http\Controllers\Admin\RescheduleManagementController::class, 'index'])->name('reschedules.index');
    Route::post('reschedules/{reschedule}/approve', [\App\Http\Controllers\Admin\RescheduleManagementController::class, 'approve'])->name('reschedules.approve');
    Route::post('reschedules/{reschedule}/reject', [\App\Http\Controllers\Admin\RescheduleManagementController::class, 'reject'])->name('reschedules.reject');
    
    // Reports
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sales', [\App\Http\Controllers\Admin\ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/bookings', [\App\Http\Controllers\Admin\ReportController::class, 'bookings'])->name('reports.bookings');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');
    
    // Reports (Read-only for owner)
    Route::get('reports', [\App\Http\Controllers\Owner\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sales', [\App\Http\Controllers\Owner\ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/performance', [\App\Http\Controllers\Owner\ReportController::class, 'performance'])->name('reports.performance');
    Route::get('reports/analytics', [\App\Http\Controllers\Owner\ReportController::class, 'analytics'])->name('reports.analytics');
});

// User Routes
Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {
    // Schedule Search
    Route::get('schedules/search', [\App\Http\Controllers\ScheduleController::class, 'search'])->name('schedules.search');
    Route::get('schedules/{schedule}', [\App\Http\Controllers\ScheduleController::class, 'show'])->name('schedules.show');
    
    // Booking Process
    Route::get('bookings', [\App\Http\Controllers\BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/create/{schedule}', [\App\Http\Controllers\BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [\App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [\App\Http\Controllers\BookingController::class, 'show'])->name('bookings.show');
    
    // Payment Process
    Route::get('payments/create/{booking}', [\App\Http\Controllers\PaymentController::class, 'create'])->name('payments.create');
    Route::post('payments', [\App\Http\Controllers\PaymentController::class, 'store'])->name('payments.store');
    
    // Tickets
    Route::get('tickets/{ticket}', [\App\Http\Controllers\TicketController::class, 'show'])->name('tickets.show');
    
    // Cancellation
    Route::get('cancellations/create/{booking}', [\App\Http\Controllers\CancellationController::class, 'create'])->name('cancellations.create');
    Route::post('cancellations', [\App\Http\Controllers\CancellationController::class, 'store'])->name('cancellations.store');
    
    // Reschedule
    Route::get('reschedules/create/{booking}', [\App\Http\Controllers\RescheduleController::class, 'create'])->name('reschedules.create');
    Route::post('reschedules', [\App\Http\Controllers\RescheduleController::class, 'store'])->name('reschedules.store');
});

// Public Routes (Guest can access)
Route::get('schedules/search', [\App\Http\Controllers\ScheduleController::class, 'search'])->name('schedules.search');
Route::post('schedules/search', [\App\Http\Controllers\ScheduleController::class, 'searchResults'])->name('schedules.search.results');
