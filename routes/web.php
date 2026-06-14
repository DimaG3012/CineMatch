<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\CinemaController as AdminCinemaController;
use App\Http\Controllers\Admin\HallController as AdminHallController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\GenreController as AdminGenreController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/schedule', [HomeController::class, 'schedule'])->name('schedule');

// Movies
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
Route::post('/movies/{movie}/favorite', [MovieController::class, 'toggleFavorite'])->name('movies.favorite')->middleware('auth');
Route::post('/movies/{movie}/rate', [MovieController::class, 'rate'])->name('movies.rate')->middleware('auth');

// Cinemas
Route::get('/cinemas', [CinemaController::class, 'index'])->name('cinemas.index');
Route::get('/cinemas/{cinema}', [CinemaController::class, 'show'])->name('cinemas.show');

// Booking (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/booking/{session}/seats', [BookingController::class, 'selectSeats'])->name('booking.seats');
    Route::post('/booking/{session}/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/confirmation/{order}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
});

// Profile (auth required)
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/tickets', [ProfileController::class, 'tickets'])->name('tickets');
    Route::get('/history', [ProfileController::class, 'history'])->name('history');
    Route::get('/favorites', [ProfileController::class, 'favorites'])->name('favorites');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::post('/settings', [ProfileController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/password', [ProfileController::class, 'updatePassword'])->name('settings.password');
});

// Recommendations (auth required)
Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index')->middleware('auth');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('movies', AdminMovieController::class);
    Route::resource('cinemas', AdminCinemaController::class);
    Route::resource('halls', AdminHallController::class)->except(['show', 'edit', 'update']);
    Route::resource('sessions', AdminSessionController::class);
    Route::resource('users', AdminUserController::class)->except(['create', 'store', 'show']);
    Route::resource('genres', AdminGenreController::class)->only(['index', 'store', 'destroy']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});
