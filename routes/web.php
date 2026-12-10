<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\JobPostingController;
use App\Http\Controllers\AssessmentController;
use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $today = today();

    $jobs = JobPosting::query()
        ->where('is_active', true)
        ->whereDate('opened_at', '<=', $today)
        ->whereDate('closed_at', '>=', $today)
        ->latest('opened_at')
        ->latest('id')
        ->get();

    return view('home', compact('jobs'));
});


Route::get('/lowongan', function () {

    $today = today();

    $jobs = JobPosting::query()
        ->where('is_active', true)
        ->whereDate('opened_at', '<=', $today)
        ->whereDate('closed_at', '>=', $today)
        ->latest('opened_at')
        ->latest('id')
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

/* Asesmen Pegawai */

Route::get('/asesment-1', [AssessmentController::class, 'create'])
    ->name('assessments.first.create');

Route::post('/asesment-1', [AssessmentController::class, 'store'])
    ->name('assessments.first.store');
    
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

        $today = today();

        $lowonganAktif = JobPosting::query()
            ->where('is_active', true)
            ->whereDate('opened_at', '<=', $today)
            ->whereDate('closed_at', '>=', $today)
            ->withCount('applications')
            ->latest('opened_at')
            ->latest('id')
            ->get();

        $totalPendaftar = $lowonganAktif->sum(
            'applications_count'
        );

        $pendaftarBaru = Application::query()
            ->whereDate('created_at', $today)
            ->whereHas('jobPosting', function ($query) use ($today) {

                $query
                    ->where('is_active', true)
                    ->whereDate('opened_at', '<=', $today)
                    ->whereDate('closed_at', '>=', $today);

            })
            ->count();

        $jumlahLowonganAktif = $lowonganAktif->count();

        return view(
            'admin.dashboard',
            compact(
                'totalPendaftar',
                'pendaftarBaru',
                'jumlahLowonganAktif',
                'lowonganAktif'
            )
        );

    })->name('admin.dashboard');


    Route::get(
        '/pendaftar',
        [AdminApplicationController::class, 'index']
    )->name('admin.applications.index');


    Route::delete(
        '/pendaftar/{application}',
        [AdminApplicationController::class, 'destroy']
    )->name('admin.applications.destroy');


    Route::resource('lowongan', JobPostingController::class)
        ->except(['show']);

});