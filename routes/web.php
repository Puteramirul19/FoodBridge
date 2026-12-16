<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Partner;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Rescuer\RescueController;
use Illuminate\Support\Facades\Route;

// Open to everyone
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/food', [FoodController::class, 'index'])->name('food.index');
Route::get('/food/{listing}', [FoodController::class, 'show'])->name('food.show');
Route::get('/shops/{partner}', [FoodController::class, 'shop'])->name('shops.show');
Route::post('/locale', LocaleController::class)->name('locale');
Route::post('/demo/{role}', DemoLoginController::class)->middleware('throttle:20,1')->name('demo.login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware(['demo.locked', 'throttle:10,1']);
    Route::get('/register/shop', [RegisterController::class, 'createShop'])->name('register.shop');
    Route::post('/register/shop', [RegisterController::class, 'storeShop'])->middleware(['demo.locked', 'throttle:10,1']);
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware(['demo.locked', 'throttle:5,1'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware(['demo.locked', 'throttle:5,1'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->middleware('demo.locked')->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->middleware('demo.locked')->name('profile.password');

    Route::middleware('role:rescuer')->name('rescues.')->group(function () {
        Route::get('/food/{listing}/reserve', [RescueController::class, 'create'])->name('create');
        Route::post('/food/{listing}/reserve', [RescueController::class, 'store'])->name('store');
        Route::get('/pickups', [RescueController::class, 'index'])->name('index');
        Route::get('/pickups/{rescue}', [RescueController::class, 'show'])->name('show');
        Route::post('/pickups/{rescue}/cancel', [RescueController::class, 'cancel'])->name('cancel');
    });

    Route::middleware('role:partner')->prefix('partner')->name('partner.')->group(function () {
        Route::get('/', Partner\DashboardController::class)->name('dashboard');
        Route::resource('listings', Partner\ListingController::class)->except('destroy');
        Route::post('/listings/{listing}/withdraw', [Partner\ListingController::class, 'withdraw'])->middleware('demo.locked')->name('listings.withdraw');
        // Slows down anyone guessing codes.
        Route::post('/pickups/find', [Partner\PickupController::class, 'find'])->middleware('throttle:30,1')->name('pickups.find');
        Route::get('/pickups/{rescue}', [Partner\PickupController::class, 'show'])->name('pickups.show');
        Route::post('/pickups/{rescue}/collect', [Partner\PickupController::class, 'collect'])->name('pickups.collect');
        Route::get('/shop', [Partner\ShopController::class, 'edit'])->name('shop.edit');
        Route::put('/shop', [Partner\ShopController::class, 'update'])->middleware('demo.locked')->name('shop.update');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/accounts', [Admin\AccountController::class, 'index'])->name('accounts.index');
        Route::put('/accounts/{user}/status', [Admin\AccountController::class, 'status'])->middleware('demo.locked')->name('accounts.status');
        Route::post('/shops/{partner}/approve', [Admin\AccountController::class, 'approve'])->name('shops.approve');
        Route::get('/export', Admin\ExportController::class)->name('export');
    });
});
