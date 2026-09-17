<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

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
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/pendaftar', [AdminApplicationController::class, 'index'])
        ->name('admin.applications.index');

});