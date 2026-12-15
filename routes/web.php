<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\EmployeeAssessmentController;
use App\Http\Controllers\Admin\JobPostingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AssessmentController;
use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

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

    return view('jobs.index', compact('jobs'));

})->name('jobs.index');


Route::get('/lamar', [ApplicationController::class, 'create'])
    ->name('applications.create');

Route::post('/lamar', [ApplicationController::class, 'store'])
    ->name('applications.store');


/*
|--------------------------------------------------------------------------
| EMPLOYEE ASSESSMENT PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/asesment-1', [AssessmentController::class, 'create'])
    ->name('assessments.first.create');

Route::post('/asesment-1', [AssessmentController::class, 'store'])
    ->name('assessments.first.store');


/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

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

        $totalPendaftar = $lowonganAktif->sum('applications_count');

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


    /*
    |--------------------------------------------------------------------------
    | APPLICATION MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/pendaftar', [AdminApplicationController::class, 'index'])
        ->name('admin.applications.index');

    Route::delete('/pendaftar/{application}', [AdminApplicationController::class, 'destroy'])
        ->name('admin.applications.destroy');


    /*
    |--------------------------------------------------------------------------
    | JOB POSTING MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::resource('lowongan', JobPostingController::class)
        ->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE ASSESSMENT MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/asesmen-pegawai',
        [EmployeeAssessmentController::class, 'index']
    )->name('admin.employee-assessments.index');

    Route::get(
        '/asesmen-pegawai/export',
        [EmployeeAssessmentController::class, 'export']
    )->name('admin.employee-assessments.export');

    Route::get(
        '/asesmen-pegawai/{employeeAssessment}',
        [EmployeeAssessmentController::class, 'show']
    )->name('admin.employee-assessments.show');

    Route::delete(
        '/asesmen-pegawai/{employeeAssessment}',
        [EmployeeAssessmentController::class, 'destroy']
    )->name('admin.employee-assessments.destroy');

});