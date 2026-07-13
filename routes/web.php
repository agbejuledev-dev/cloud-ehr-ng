<?php

use App\Http\Controllers\SystemHealthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/health', SystemHealthController::class)
    ->middleware('throttle:30,1')
    ->name('health');
