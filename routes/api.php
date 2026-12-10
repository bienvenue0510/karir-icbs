<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeSyncController;

Route::post('/employees/sync', [EmployeeSyncController::class, 'sync']);
