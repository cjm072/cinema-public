<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ShowtimeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookedSeatController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;

use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\ShowtimeController as AdminShowtimeController;

// ======================================================
// PUBLIC
// ======================================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook']);


// ======================================================
// AUTHENTICATED USER ROUTES
// ======================================================
Route::middleware('auth:sanctum')->group(function () {

    // --------------------------------------------------
    // Authentication / User
    // --------------------------------------------------
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // --------------------------------------------------
    // Profile
    // --------------------------------------------------
    Route::post('/profile/verifyPassword', [UserController::class, 'verifyPassword']);
    Route::put('/profile/updatePassword', [UserController::class, 'updatePassword']);

    // --------------------------------------------------
    // Movies
    // --------------------------------------------------
    Route::get('/movies/{movie}/showtimes', [MovieController::class, 'showtimes']);
    Route::get('/movies/top10', [MovieController::class, 'top10']);
    Route::apiResource('movies', MovieController::class);

    // --------------------------------------------------
    // Halls & Seats
    // --------------------------------------------------
    Route::get('/halls/{hall}/seats', [HallController::class, 'seats']);
    Route::apiResource('halls', HallController::class);


    // --------------------------------------------------
    // Showtimes
    // --------------------------------------------------
    Route::apiResource('showtimes', ShowtimeController::class);
    Route::get('/showtimes/{showtimeId}/booked-seats', [BookedSeatController::class, 'index']);


    // --------------------------------------------------
    // Bookings
    // --------------------------------------------------
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::post('/bookings/{booking}/confirm-payment', [BookingController::class, 'confirmPayment']);
    Route::apiResource('bookings', BookingController::class);

    // --------------------------------------------------
    // Booked Seats
    // --------------------------------------------------
    Route::post('/booked-seats/toggle', [BookedSeatController::class, 'toggleLock']);


    // --------------------------------------------------
    // Payments
    // --------------------------------------------------
    Route::post('/payment-intent', [PaymentController::class, 'createPaymentIntent']);
    Route::get('/bookings/{bookingId}/payment-status', [PaymentController::class, 'getPaymentStatus']);


    // --------------------------------------------------
    // Tickets
    // --------------------------------------------------
    Route::get('/users/{user}/tickets', [TicketController::class, 'userTickets']);
});

// ======================================================
// ADMIN ROUTES
// ======================================================
Route::middleware(['auth:sanctum', 'role:admin,staff'])
    ->prefix('admin')
    ->group(function () {

        Route::apiResource('movies', AdminMovieController::class);

        Route::get('/cinemas/{cinema}/dashboard', [CinemaController::class, 'dashboard']);
        
        Route::get('/cinemas/{cinema}/halls', [HallController::class, 'hallsByCinema']);

        Route::apiResource('cinemas', CinemaController::class);

        Route::get('/cinemas/{cinema}/showtimes', [AdminShowtimeController::class, 'showtimesByCinema']);

        Route::post('/tickets/scan', [TicketController::class, 'scanTicket']);
    });