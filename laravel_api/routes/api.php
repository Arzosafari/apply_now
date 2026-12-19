<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;

// Public API
Route::prefix('public')->group(function () {
    Route::get('/site', [PublicController::class, 'site']);
    Route::get('/services', [PublicController::class, 'services']);
    Route::get('/destinations', [PublicController::class, 'destinations']);
    Route::get('/experts', [PublicController::class, 'experts']);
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

    Route::middleware('auth:admin')->group(function () {
        Route::apiResource('services', AdminController\ServiceController::class);
        Route::apiResource('destinations', AdminController\DestinationController::class);
        Route::apiResource('experts', AdminController\ExpertController::class);
        Route::apiResource('testimonials', AdminController\TestimonialController::class);
        Route::apiResource('video-testimonials', AdminController\VideoTestimonialController::class);
        Route::apiResource('study-programs', AdminController\StudyProgramController::class);
        Route::apiResource('consultations', AdminController\ConsultationController::class);
        Route::apiResource('messages', AdminController\ContactMessageController::class);
    });
});
