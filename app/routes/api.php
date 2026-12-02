<?php

use App\Http\Controllers\Api\V1Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('settings', [V1Controller::class, 'settings']);
    Route::get('services', [V1Controller::class, 'services']);
    Route::get('gallery', [V1Controller::class, 'gallery']);
    Route::get('posts', [V1Controller::class, 'posts']);
    Route::get('posts/{slug}', [V1Controller::class, 'post']);
    Route::get('testimonials', [V1Controller::class, 'testimonials']);
    // Later: auth (Sanctum), bookings, payments → add here, same versioned group.
});
