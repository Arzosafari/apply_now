<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Apply Now API']);
});

// Include API routes
require __DIR__.'/api.php';
