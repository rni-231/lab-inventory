<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;

use App\Models\Inventory;
use App\Models\Category;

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

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::view('/admin/dashboard', 'admin.dashboard')
        ->name('admin.dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('inventories', InventoryController::class);
    Route::resource('users', UserController::class);

});

// Mahasiswa and dosen routes
Route::middleware(['auth', 'role:mahasiswa|dosen'])->group(function () {

    Route::get('/user/dashboard', function () {

        $availableItems = Inventory::where('is_active', true)
            ->where('available_quantity', '>', 0);

        $availableCount = (clone $availableItems)->count();

        $availableQuantity = (clone $availableItems)
            ->sum('available_quantity');

        $categoryCount = Category::whereHas('inventories', function ($query) {
            $query->where('is_active', true)
                ->where('available_quantity', '>', 0);
        })->count();

        $inventories = Inventory::with(['category', 'location'])
            ->where('is_active', true)
            ->where('available_quantity', '>', 0)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'availableCount',
            'availableQuantity',
            'categoryCount',
            'inventories'
        ));

    })->name('user.dashboard');

});
