<?php

use Illuminate\Support\Facades\Route;

// Services document — must be defined before the SPA catch-all
Route::get('/services-document', function () {
    return view('services-document');
});

// Serve the Vue SPA for all other routes
Route::get('/{any?}', function () {
    return view('welcome');
})->where('any', '.*');
