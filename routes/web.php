<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\EmployerJobController;
use App\Http\Controllers\EmployerProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        return redirect('/admin');
    }

    if ($user->hasRole('employer')) {
        return redirect()->route('employer.dashboard');
    }

    return redirect()->route('jobs.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/employee', [ProfileController::class, 'updateEmployeeProfile'])->name('profile.update-employee');

    Route::get('/employee/applications', [ApplicationController::class, 'myApplications'])->name('employee.applications');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');

    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
});

Route::middleware(['auth'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/dashboard', [EmployerJobController::class, 'dashboard'])->name('dashboard');

        Route::get('/jobs/create', [EmployerJobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [EmployerJobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [EmployerJobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [EmployerJobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}', [EmployerJobController::class, 'destroy'])->name('jobs.destroy');

        Route::get('/jobs/{job}/applications', [App\Http\Controllers\ApplicationController::class, 'index'])->name('jobs.applications');
        Route::patch('/applications/{application}/accept', [App\Http\Controllers\ApplicationController::class, 'accept'])->name('applications.accept');
        Route::patch('/applications/{application}/reject', [App\Http\Controllers\ApplicationController::class, 'reject'])->name('applications.reject');

        Route::get('/company/profile', [EmployerProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/company/profile', [EmployerProfileController::class, 'update'])->name('profile.update');
    });

require __DIR__ . '/auth.php';
