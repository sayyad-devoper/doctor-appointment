<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\PatientAppointmentController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PatientReviewController;
use App\Http\Controllers\Api\PatientServiceController;
use App\Http\Controllers\Api\PatientVideoController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\API\ThumbnailController;
use App\Http\Controllers\Api\VideoController;
use Illuminate\Support\Facades\Route;


Route::post('/login', [LoginController::class, 'login']);

Route::post('/register', [LoginController::class, 'register']);

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
    // Routes for Admin
    Route::middleware(['admin'])->group(function () {

        Route::get('/patients', [PatientController::class, 'index']);
        Route::post('/patients', [PatientController::class, 'store']);
        Route::put('/patients/{patient}', [PatientController::class, 'update']);
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy']);

        Route::get('/reviews', [ReviewController::class, 'index']);
        Route::put('/reviews/{review}/status', [ReviewController::class, 'updateStatus']);
        Route::get('/reviews/statuses', [ReviewController::class, 'getAllStatuses']);

        Route::get('/videos', [VideoController::class, 'index']);
        Route::post('/videos', [VideoController::class, 'store']);
        Route::put('/videos/{video}', [VideoController::class, 'update']);
        Route::delete('/videos/{video}', [VideoController::class, 'destroy']);

        Route::get('/services', [ServiceController::class, 'index']);
        Route::post('/services', [ServiceController::class, 'store']);
        Route::get('/services/{service}', [ServiceController::class, 'show']);
        Route::put('/services/{service}', [ServiceController::class, 'update']);
        Route::delete('/services/{service}', [ServiceController::class, 'destroy']);

        Route::get('/appointments/new', [AppointmentController::class, 'getNewAppointments']);
        Route::get('/appointments/scheduled', [AppointmentController::class, 'getScheduledAppointments']);
        Route::get('/appointments/cancelled', [AppointmentController::class, 'getCancelledAppointments']);
        Route::put('/appointments', [AppointmentController::class, 'updateAppointmentStatus']);
        Route::get('/appointments/statuses', [AppointmentController::class, 'getAppointmentStatuses']);

        Route::post('/appointments', [AppointmentController::class, 'createAppointment']);

        Route::get('/appointments/services', [AppointmentController::class, 'getServices']);
        Route::get('/appointments/patients', [AppointmentController::class, 'getPatients']);

        Route::post('/thumbnail', [ThumbnailController::class, 'storeThumbnail']);
    });


    Route::middleware(['patient'])->group(function () {

        Route::get('/patient-reviews', [PatientReviewController::class, 'index']);
        Route::post('/patient-reviews', [PatientReviewController::class, 'create']);

        Route::get('/patient-videos', [PatientVideoController::class, 'index']);
        Route::put('/patient-videos/{video}/views', [PatientVideoController::class, 'updateViews']);
        Route::put('/patient-videos/{video}/likes', [PatientVideoController::class, 'updateLikes']);
        Route::put('/patient-videos/{video}/dislikes', [PatientVideoController::class, 'updateDislikes']);

        Route::get('/patient-services', [PatientServiceController::class, 'index']);

        Route::get('/patient-appointments', [PatientAppointmentController::class, 'index']);
        Route::post('/patient-appointments', [PatientAppointmentController::class, 'store']);
    });

    Route::get('/appointments/available-time-slots', [AppointmentController::class, 'availableTimeSlots'])
        ->name('appointments.available-time-slots');

});
