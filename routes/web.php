<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\JobPostingController;
use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $jobs = \App\Models\JobPosting::where('is_active', true)
        ->latest()
        ->get();

    return view(
        'home',
        compact('jobs')
    );
});

Route::get('/lowongan', function () {

    $jobs = \App\Models\JobPosting::latest()
        ->get();

    return view(
        'jobs.index',
        compact('jobs')
    );
})->name('jobs.index');

Route::get('/lamar', [ApplicationController::class, 'create'])
    ->name('applications.create');

Route::post('/lamar', [ApplicationController::class, 'store'])
    ->name('applications.store');


/* Admin Authentication */

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');


/* Admin Panel */

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/', function () {

        $totalPendaftar = Application::count();

        $pendaftarBaru = Application::whereDate(
            'created_at',
            today()
        )->count();

        $lowonganAktif = JobPosting::where(
            'is_active',
            true
        )->count();

        return view(
            'admin.dashboard',
            compact(
                'totalPendaftar',
                'pendaftarBaru',
                'lowonganAktif'
            )
        );
    })->name('admin.dashboard');

    Route::get('/pendaftar', [AdminApplicationController::class, 'index'])
        ->name('admin.applications.index');

    Route::delete('/pendaftar/{application}', [AdminApplicationController::class, 'destroy'])
        ->name('admin.applications.destroy');

    Route::resource('lowongan', JobPostingController::class)
    ->except(['show']);

});