<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/package/{id}', [HomeController::class, 'packageDetails'])->name('package.details');

// Auth routes 
Route::get('/login', fn() => view('pages.login'))->name('login');
Route::post('/login', [AuthController::class, 'loginCheck'])->name('loginCheck');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/signup', [AuthController::class, 'viewSignup'])->name('viewSignup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');

// Authenticated routes
Route::middleware('auth')->group(function () {
    
    // User profile
    Route::get('/profile', [AuthController::class, 'viewProfile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Create session booking
    Route::post('/booking/create', [BookingController::class, 'createBooking'])->name('createBooking');

    // Admin dashboard home
    Route::get('/admin-panel', function () {
        $totalUsers = \App\Models\User::count();
        $activeServices = \App\Models\Service::where('isActive', true)->count();
        $totalTrainers = \App\Models\Trainer::count();
        
        // Link to the real Booking model counts:
        $totalBookings = \App\Models\Booking::count();
        $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
        $recentBookings = \App\Models\Booking::with(['user', 'service'])->orderBy('created_at', 'desc')->take(5)->get();
        $recentUsers = \App\Models\User::orderBy('created_at', 'desc')->take(5)->get();

        return view('pages.admin-panel.home', compact(
            'totalUsers', 
            'activeServices', 
            'totalTrainers',
            'totalBookings', 
            'pendingBookings', 
            'recentBookings', 
            'recentUsers'
        ));
    })->name('viewAdminPanel');

    // Admin services CRUD
    Route::get('/admin-panel/services', [ServiceController::class, 'viewServiceList'])->name('viewServiceList');
    Route::get('/admin-panel/services/add', [ServiceController::class, 'viewServiceAddForm'])->name('viewServiceAddForm');
    Route::post('/admin-panel/services/store', [ServiceController::class, 'storeService'])->name('storeService');
    Route::get('/admin-panel/services/edit/{id}', [ServiceController::class, 'viewServiceEditForm'])->name('viewServiceEditForm');
    Route::post('/admin-panel/services/edit', [ServiceController::class, 'editService'])->name('editService');
    Route::get('/admin-panel/services/delete/{id}', [ServiceController::class, 'deleteService'])->name('deleteService');

    // Admin bookings CRUD
    Route::get('/admin-panel/bookings', [BookingController::class, 'viewBookingList'])->name('viewBookingList');
    Route::post('/admin-panel/bookings/status/{id}', [BookingController::class, 'updateBookingStatus'])->name('updateBookingStatus');
    Route::get('/admin-panel/bookings/delete/{id}', [BookingController::class, 'deleteBooking'])->name('deleteBooking');

    // User management
    Route::get('/admin-panel/users', [UserController::class, 'viewUserList'])->name('viewUserList');

    // Admin trainers CRUD
    Route::get('/admin-panel/trainers', [TrainerController::class, 'viewTrainerList'])->name('viewTrainerList');
    Route::get('/admin-panel/trainers/add', [TrainerController::class, 'viewTrainerAddForm'])->name('viewTrainerAddForm');
    Route::post('/admin-panel/trainers/store', [TrainerController::class, 'storeTrainer'])->name('storeTrainer');
    Route::get('/admin-panel/trainers/edit/{id}', [TrainerController::class, 'viewTrainerEditForm'])->name('viewTrainerEditForm');
    Route::post('/admin-panel/trainers/edit', [TrainerController::class, 'editTrainer'])->name('editTrainer');
    Route::get('/admin-panel/trainers/delete/{id}', [TrainerController::class, 'deleteTrainer'])->name('deleteTrainer');
});
