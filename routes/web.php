<?php

use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/lamar', [ApplicationController::class, 'create'])
    ->name('applications.create');

Route::post('/lamar', [ApplicationController::class, 'store'])
    ->name('applications.store');

Route::get('/test-google-script', function () {
    $testContent = 'TEST PDF - Dikirim dari Laravel ke Google Drive.';

    $response = Http::post(
        config('services.google_apps_script.url'),
        [
            'application_code' => 'APP-TEST-003',
            'name' => 'Randi Test Laravel',
            'formasi' => 'Guru Bidang Studi',
            'file_name' => 'APP-TEST-003.pdf',
            'file_base64' => base64_encode($testContent),
        ]
    );

    return $response->json();
});