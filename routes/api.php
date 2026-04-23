<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AboutController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\TestimonialController;

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    /*
    |-------------------------------------------------
    | AUTH ROUTES (PUBLIC)
    |-------------------------------------------------
    */
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    /*
    |-------------------------------------------------
    | PUBLIC DATA ROUTES
    |-------------------------------------------------
    */
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);

    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/blogs', [BlogController::class, 'index']);
    Route::get('/blogs/{id}', [BlogController::class, 'show']);

    Route::get('/testimonials', [TestimonialController::class, 'index']);
    Route::get('/about', [AboutController::class, 'index']);

    /*
    |-------------------------------------------------
    | AUTH PROTECTED ROUTES (SANCTUM)
    |-------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        /*
        |---------------------------------------------
        | USER / DASHBOARD
        |---------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index']);

        /*
        |---------------------------------------------
        | COURSE ACTIONS
        |---------------------------------------------
        */
        Route::post('/courses', [CourseController::class, 'store']);

        /*
        |---------------------------------------------
        | ENROLLMENT
        |---------------------------------------------
        */
        Route::post('/enroll', [EnrollmentController::class, 'enroll']);
        Route::get('/my-courses', [EnrollmentController::class, 'myCourses']);

        /*
        |---------------------------------------------
        | REVIEWS
        |---------------------------------------------
        */
        Route::post('/review', [ReviewController::class, 'store']);

        /*
        |---------------------------------------------
        | PAYMENT FLOW (IMPORTANT FIX)
        |---------------------------------------------
        */
        Route::post('/create-order', [PaymentController::class, 'createOrder']);
        // Route::post('/payment', [PaymentController::class, 'pay']);
        Route::post('/verify-payment', [PaymentController::class, 'verifyAndPay']);
    });

});