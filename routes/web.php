<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\TravelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TravelController::class, 'home'])->name('home');
Route::get('/Home', [TravelController::class, 'homeWithGlobe'])->name('home.globe');
Route::get('/explore', [TravelController::class, 'explore'])->name('explore');
Route::get('/destinations/{destination}', [TravelController::class, 'destination'])->name('destinations.show');
Route::get('/search', [TravelController::class, 'search'])->name('search');
Route::get('/offers', [TravelController::class, 'offers'])->name('offers');
Route::get('/support', [TravelController::class, 'support'])->name('support');

Route::get('/planner', [PlannerController::class, 'create'])->name('planner.create');
Route::post('/planner', [PlannerController::class, 'store'])->name('planner.store');
Route::patch('/planner/{token}', [PlannerController::class, 'update'])->name('planner.update');
Route::get('/planner/{token}', [PlannerController::class, 'show'])->name('planner.show');

Route::get('/book/{item}', [BookingController::class, 'selection'])->name('selection');
Route::get('/book/{item}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
Route::post('/book/{item}', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/confirmation/{reference}', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
Route::get('/my-trips', [BookingController::class, 'trips'])->name('bookings.index');
Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
foreach (['countries', 'flights', 'hotels', 'experiences', 'premium', 'visa', 'tokyo', 'holidays/japan'] as $page) {
    Route::view('/'.$page, 'voy.'.str_replace('holidays/', '', $page));
}
Route::view('/country/{country}', 'voy.country')->whereIn('country', ['japan', 'india', 'france', 'switzerland', 'indonesia']);
foreach (['trains' => 'train', 'buses' => 'bus'] as $path => $type) {
    Route::get('/'.$path, [TravelController::class, 'search'])->defaults('mode', $type);
}
Route::get('/book/{item}/tour', [BookingController::class, 'selection'])->name('tour');
Route::get('/book/{item}/seats', [BookingController::class, 'selection'])->name('seats');
Route::view('/account', 'voy.account')->middleware('auth');
Route::patch('/account', [AuthController::class, 'profile'])->middleware('auth');
Route::post('/requests', [TravelController::class, 'enquiry'])->middleware('throttle:15,1');
Route::get('/world', [TravelController::class, 'explore'])->name('world');
