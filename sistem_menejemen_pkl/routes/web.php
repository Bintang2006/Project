<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PklApplicationController;
use App\Http\Controllers\PklJournalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\MentorController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\UserImportController;
use App\Http\Controllers\Admin\PklController as AdminPklController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (only accessible when not authenticated)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('pkl')->middleware('role:user')->name('pkl.')->group(function () {
        Route::get('/applications', [PklApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/create', [PklApplicationController::class, 'create'])->name('applications.create');
        Route::post('/applications', [PklApplicationController::class, 'store'])->name('applications.store');
        Route::get('/applications/{pklApplication}', [PklApplicationController::class, 'show'])->name('applications.show');
        Route::post('/applications/{pklApplication}/journals', [PklJournalController::class, 'store'])->name('journals.store');
    });

    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::get('/users/{user}/password', [UserController::class, 'editPassword'])->name('users.password.edit');
        Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password.update');
        Route::put('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status.update');

        Route::get('/users/import', [UserImportController::class, 'create'])->name('users.import.create');
        Route::post('/users/import/preview', [UserImportController::class, 'preview'])->name('users.import.preview');
        Route::post('/users/import/execute', [UserImportController::class, 'import'])->name('users.import.execute');

        Route::resource('companies', CompanyController::class)->except(['show']);
        Route::resource('mentors', MentorController::class)->except(['show']);
        Route::resource('academic-years', AcademicYearController::class)->except(['show']);

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

        Route::get('/pkl', [AdminPklController::class, 'index'])->name('pkl.index');
        Route::get('/pkl/{pklApplication}', [AdminPklController::class, 'show'])->name('pkl.show');
        Route::put('/pkl/{pklApplication}/status', [AdminPklController::class, 'updateStatus'])->name('pkl.status');
        Route::post('/pkl/{pklApplication}/assessment', [AdminPklController::class, 'storeAssessment'])->name('pkl.assessment');
    });
});
