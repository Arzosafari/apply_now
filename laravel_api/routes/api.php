<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\Api\Admin\ServiceController;
use App\Http\Controllers\Api\Admin\DestinationController;
use App\Http\Controllers\Api\Admin\ExpertController;
use App\Http\Controllers\Api\Admin\TestimonialController;
use App\Http\Controllers\Api\Admin\VideoTestimonialController;
use App\Http\Controllers\Api\Admin\StudyProgramController;
use App\Http\Controllers\Api\Admin\ConsultationController;
use App\Http\Controllers\Api\Admin\ContactMessageController;
use App\Http\Controllers\Api\AuthController;

// Public API
Route::prefix('public')->group(function () {
    Route::get('/site', [PublicController::class, 'site']);
    Route::get('/services', [PublicController::class, 'services']);
    Route::get('/services/{slug}', [PublicController::class, 'serviceDetail']);
    Route::get('/destinations', [PublicController::class, 'destinations']);
    Route::get('/destinations/{slug}', [PublicController::class, 'destinationDetail']);
    Route::get('/experts', [PublicController::class, 'experts']);
    Route::get('/experts/{slug}', [PublicController::class, 'expertDetail']);
    Route::get('/testimonials', [PublicController::class, 'testimonials']);
    Route::get('/video-testimonials', [PublicController::class, 'videoTestimonials']);
    Route::get('/study-programs', [PublicController::class, 'studyPrograms']);
    Route::get('/study-programs/{slug}', [PublicController::class, 'studyProgramDetail']);
    Route::post('/consultations', [PublicController::class, 'createConsultation']);
    Route::post('/contact', [PublicController::class, 'createContactMessage']);
});

// Admin API
Route::prefix('admin')->group(function () {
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
        Route::apiResource('video-testimonials', VideoTestimonialController::class);
        Route::apiResource('study-programs', StudyProgramController::class);
        Route::apiResource('consultations', ConsultationController::class)->except(['store']);
        Route::apiResource('messages', ContactMessageController::class)->except(['store']);
        Route::apiResource('contact-messages', ContactMessageController::class)->except(['store']); // Alias for frontend compatibility
        Route::get('/payments', [AuthController::class, 'payments']); // Placeholder
        Route::get('/packages', [AuthController::class, 'packages']); // Placeholder
        Route::get('/articles', [AuthController::class, 'articles']); // Placeholder
        Route::get('/categories', [AuthController::class, 'categories']); // Placeholder
        Route::get('/faqs', [AuthController::class, 'faqs']); // Placeholder
        Route::get('/settings', [AuthController::class, 'settings']); // Placeholder
        Route::put('/settings', [AuthController::class, 'updateSettings']); // Placeholder
        Route::get('/legal', [AuthController::class, 'legal']); // Placeholder
        Route::post('/uploads', [AuthController::class, 'upload']);
    });
});
