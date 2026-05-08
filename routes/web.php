<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// --- Public Access Routes --- //
Route::get('/', function () {
    return view('welcome'); });
Route::get('/services', function () {
    return view('services'); });
Route::get('/about', function () {
    return view('about'); });
Route::get('/contact', function () {
    return view('contact'); });

// --- Functional Endpoints --- //
Route::post('/track', [DashboardController::class, 'trackPackage']);

Route::post('/subscribe', function (Request $request) {
    return redirect('/')->with('status', 'Email ' . $request->input('email', 'received') . ' securely added to VIP Pipeline.');
});

// --- Authentication --- //
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login-post', [AuthController::class, 'authenticate']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Secured Dashboards (Requires Auth middleware via Controller) --- //
Route::get('/dashboard/admin', [DashboardController::class, 'admin']);
Route::get('/dashboard/manager', [DashboardController::class, 'manager']);
Route::get('/dashboard/staff', [DashboardController::class, 'staff']);

// --- CRUD Operations --- //
Route::post('/shipment/add', [DashboardController::class, 'storeShipment'])->middleware('auth');
Route::delete('/shipment/{id}', [DashboardController::class, 'destroyShipment'])->middleware('auth');

Route::post('/admin/user/add', [DashboardController::class, 'storeUser'])->middleware('auth');
Route::delete('/admin/user/{id}', [DashboardController::class, 'destroyUser'])->middleware('auth');
