<?php

declare(strict_types=1);

// Web routes disabled - API only application
// Scramble documentation available at /docs/api
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Welcome to API!'
    ]);
});
