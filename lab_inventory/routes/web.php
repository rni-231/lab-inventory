
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InventoryController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Temporary dashboard route (remove when no longer needed)
Route::view('/dashboard', 'dashboard')
    ->middleware('auth');

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Admin dashboard placeholder - coordinate with your teammate
    // Route::view('/admin/dashboard', 'admin.dashboard')
    //     ->name('admin.dashboard');

    // Inventory management
    Route::resource('categories', CategoryController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('inventories', InventoryController::class);

});

// Mahasiswa and dosen routes
Route::middleware(['auth', 'role:mahasiswa|dosen'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
});
