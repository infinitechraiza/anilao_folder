<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\DivingBlogController;
use App\Http\Controllers\DiveSiteController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Http\Request;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Room routes (public)
Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);
Route::post('/rooms', [RoomController::class, 'store']);

// Certification routes (public)
Route::get('/certifications', [CertificationController::class, 'index']);
Route::get('/certifications/{id}', [CertificationController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);

    // Booking routes
    Route::post('/bookings/create', [BookingController::class, 'store']);
    Route::get('/bookings/user/{userId}', [BookingController::class, 'getUserBookings']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

    // Certification routes (user applications)
    Route::post('/certifications/apply', [CertificationController::class, 'apply']);
    Route::get('/certifications/user/{userId}', [CertificationController::class, 'getUserApplications']);
    Route::put('/certifications/applications/{id}', [CertificationController::class, 'updateApplication']);
    Route::get('/profile', [AuthController::class, 'getProfile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
});

Route::post('/certifications', [CertificationController::class, 'store']);
Route::put('/certifications/{id}', [CertificationController::class, 'update']);
Route::delete('/certifications/{id}', [CertificationController::class, 'destroy']);

Route::get('/certification-applications', [CertificationController::class, 'getApplications']);
Route::put('/certification-applications/{id}/status', [CertificationController::class, 'updateApplicationStatus']);

// Booking management routes
Route::get('/bookings', [BookingController::class, 'index']);
Route::put('/bookings/{id}/status', [BookingController::class, 'updateStatus']);
Route::put('/rooms/{id}', [RoomController::class, 'update']);
Route::delete('/rooms/{id}', [RoomController::class, 'destroy']);

// Blog routes
Route::get('/blogs', [DivingBlogController::class, 'index']);
Route::get('/blogs/{id}', [DivingBlogController::class, 'show']);
Route::post('/blogs/{id}/like', [DivingBlogController::class, 'like']);
Route::apiResource('blogs', DivingBlogController::class);

// User management routes
Route::get('/users', function () {
    return response()->json([
        'success' => true,
        'users' => User::all(),
    ]);
});

Route::put('/users/{id}', function (Request $request, $id) {
    $user = User::findOrFail($id);
    $user->update($request->only('current_certification_level'));
    return response()->json([
        'success' => true,
        'message' => 'User updated successfully',
        'user' => $user,
    ]);
});

// Dive sites routes
Route::prefix('dive-sites')->group(function () {
    Route::get('/', [DiveSiteController::class, 'index']);
    Route::post('/', [DiveSiteController::class, 'store']);
    Route::get('/stats', [DiveSiteController::class, 'stats']);
    Route::get('/{diveSite}', [DiveSiteController::class, 'show']);
    Route::put('/{diveSite}', [DiveSiteController::class, 'update']);
    Route::delete('/{diveSite}', [DiveSiteController::class, 'destroy']);
});

// Newsletter routes
Route::prefix('newsletter')->group(function () {
    Route::post('/subscribe', [NewsletterController::class, 'subscribe']);
    Route::post('/unsubscribe', [NewsletterController::class, 'unsubscribe']);
    Route::get('/stats', [NewsletterController::class, 'getStats'])->middleware('auth:sanctum');
});

// Testimonials routes
Route::prefix('testimonials')->group(function () {
    Route::get('/', [TestimonialController::class, 'index']);
    Route::post('/', [TestimonialController::class, 'store']);
    Route::get('/stats', [TestimonialController::class, 'stats']);
    Route::get('/{testimonial}', [TestimonialController::class, 'show']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::put('/{testimonial}', [TestimonialController::class, 'update']);
        Route::patch('/{testimonial}/status', [TestimonialController::class, 'updateStatus']);
        Route::delete('/{testimonial}', [TestimonialController::class, 'destroy']);
    });
});


