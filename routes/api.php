<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeSyncController;

Route::post('/employees/sync', [EmployeeSyncController::class, 'sync']);

Route::post('/employees/sync/batch', [EmployeeSyncController::class, 'storeBatch']);

Route::post('/employees/sync/finalize', [EmployeeSyncController::class, 'finalize']);

Route::post('/employees/sync/cancel', [EmployeeSyncController::class, 'cancel']);
