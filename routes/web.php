<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\AssignmentController; 
use App\Http\Controllers\AcademicSessionController; 
use App\Http\Controllers\LabSessionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordChangeController;

/* --- PUBLIC --- */
Route::get('/', [ModuleController::class, 'index'])->name('landing');
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

/* --- DASHBOARD REDIRECT --- */
Route::get('/dashboard', function () {
    $role = strtolower(auth()->user()->role); 
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('user.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

/* --- AUTHENTICATED SHARED ROUTES --- */
Route::middleware(['auth'])->group(function () {
      Route::get('/password/change', [PasswordChangeController::class, 'showChangeForm'])->name('password.change');
      Route::post('/password/update', [PasswordChangeController::class, 'updatePassword'])->name('password.update');
});

/* --- ADMIN-ONLY MANAGEMENT --- */
Route::middleware(['auth', 'can:admin-only'])->group(function () {
    
    // Lab Session Management
    Route::get('/admin/labs/create', [LabSessionController::class, 'create'])->name('lab-sessions.create');
    Route::post('/admin/labs', [LabSessionController::class, 'store'])->name('lab-sessions.store');

    // Dashboard View
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Personnel Management (DEDICATED PAGE)
    Route::get('/admin/personnel', [AdminController::class, 'indexPersonnel'])->name('admin.personnel.index');
    
    // Assignment Management
    Route::post('/assignments/store', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::post('/admin/assignments/publish', [AssignmentController::class, 'publish'])->name('assignments.publish');

    // Academic Session Management
    Route::post('/admin/academic-sessions', [AcademicSessionController::class, 'store'])->name('academic-sessions.store');
    
    // Scheduling Logic
    Route::post('/admin/auto-schedule-ict', [AssignmentController::class, 'autoScheduleICT'])->name('admin.autoScheduleICT');
    Route::post('/admin/generate-draft', [AllocationController::class, 'generateDraft'])->name('admin.generate-draft');
    Route::post('/admin/confirm-draft/{id}', [AllocationController::class, 'confirmDraft'])->name('admin.confirm-draft');
    Route::post('/admin/generate-schedule', [AllocationController::class, 'generateAutoSchedule'])->name('admin.generate');
    
    // Staff Management
    Route::get('/register', [AdminController::class, 'registerForm'])->name('register');
    Route::post('/register', [AdminController::class, 'registerStaff']);
    Route::get('/admin/staff/{id}/edit', [AdminController::class, 'editStaff'])->name('staff.edit');
    Route::put('/admin/staff/{id}/update', [AdminController::class, 'updateStaff'])->name('staff.update');
    
    // Module Management
    Route::post('/save-module', [AdminController::class, 'storeModule'])->name('module.store');
    Route::get('/modules/create', [ModuleController::class, 'create'])->name('modules.create');
    
    // Leave Review
    Route::get('/admin/leaves', [AdminController::class, 'reviewLeaves'])->name('admin.leaves');
    Route::post('/admin/leaves/approve/{id}', [AdminController::class, 'approveLeave'])->name('leave.approve');
    Route::post('/admin/leaves/reject/{id}', [AdminController::class, 'rejectLeave'])->name('leave.reject');
});

/* --- USER / TA SECTION --- */
Route::middleware(['auth'])->group(function () {
    Route::get('/my-dashboard', [UserController::class, 'mySchedule'])->name('user.dashboard');
    
    // Availability Management
    Route::get('/availability', [AvailabilityController::class, 'availabilityForm'])->name('user.availability.index');
    
    // ADDED & FIXED: This matches your form action="{{ route('availability.update') }}"
    Route::post('/availability/update', [AvailabilityController::class, 'updateAvailability'])->name('availability.update');

    // Leave and Modules
    Route::get('/leave/request', [LeaveController::class, 'create'])->name('leave.create');
    Route::post('/leave/request', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
});