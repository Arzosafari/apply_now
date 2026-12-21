<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\ServiceController;
use App\Http\Controllers\Api\Admin\DestinationController;
use App\Http\Controllers\Api\Admin\ExpertController;
use App\Http\Controllers\Api\Admin\TestimonialController;
use App\Http\Controllers\Api\Admin\VideoTestimonialController;
use App\Http\Controllers\Api\Admin\StudyProgramController;
use App\Http\Controllers\Api\Admin\ConsultationController;
use App\Http\Controllers\Api\Admin\ContactMessageController;
use App\Http\Controllers\Api\Admin\PlaceholderController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/me', [AuthController::class, 'me']);
Route::get('/session', [AuthController::class, 'me']); // Alias for me

// Custom auth middleware for admin sessions
Route::middleware('admin.auth')->group(function () {
    Route::get('/stats', [AuthController::class, 'stats']);
    Route::apiResource('services', ServiceController::class);
    Route::apiResource('destinations', DestinationController::class);
    Route::apiResource('experts', ExpertController::class);
    Route::apiResource('testimonials', TestimonialController::class);
    Route::apiResource('study-programs', StudyProgramController::class);
    Route::apiResource('consultations', ConsultationController::class)->except(['store']);
    Route::apiResource('messages', ContactMessageController::class)->except(['store']);
    Route::apiResource('contact-messages', ContactMessageController::class)->except(['store']); // Alias for frontend compatibility
    Route::get('/payments', [AuthController::class, 'payments']); // Placeholder
    Route::apiResource('packages', PlaceholderController::class); // Placeholder
    Route::apiResource('articles', PlaceholderController::class); // Placeholder
    Route::apiResource('categories', PlaceholderController::class); // Placeholder
    Route::apiResource('faqs', PlaceholderController::class); // Placeholder
    Route::get('/settings', [AuthController::class, 'settings']); // Placeholder
    Route::put('/settings', [AuthController::class, 'updateSettings']); // Placeholder
    Route::apiResource('legal', PlaceholderController::class); // Placeholder
    Route::post('/uploads', [AuthController::class, 'upload']);
});

// Video testimonials without auth for testing
Route::apiResource('video-testimonials', VideoTestimonialController::class);
