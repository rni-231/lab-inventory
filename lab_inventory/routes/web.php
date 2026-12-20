<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryExportController;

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

        // Base query for active inventory
        $activeItems = Inventory::where('is_active', true);

        // Available inventory
        $availableItems = (clone $activeItems)
            ->where('available_quantity', '>', 0);

        $availableCount = (clone $availableItems)->count();

        $availableQuantity = (clone $availableItems)
            ->sum('available_quantity');

        // Total active equipment types
        $totalInventoryCount = (clone $activeItems)->count();

        // Active equipment types with no available units
        $unavailableCount = (clone $activeItems)
            ->where('available_quantity', '<=', 0)
            ->count();

        // Categories containing available inventory
        $categoryCount = Category::whereHas('inventories', function ($query) {
            $query->where('is_active', true)
                ->where('available_quantity', '>', 0);
        })->count();

        // Recently available equipment
        $inventories = Inventory::with(['category', 'location'])
            ->where('is_active', true)
            ->where('available_quantity', '>', 0)
            ->latest()
            ->take(5)
            ->get();

        // Inventory types grouped by category
        $categoryStats = Category::whereHas('inventories', function ($query) {
            $query->where('is_active', true);
        })
            ->withCount(['inventories as inventory_count' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('name')
            ->get();

        $categoryLabels = $categoryStats->pluck('name');
        $categoryData = $categoryStats->pluck('inventory_count');

        // Inventory types grouped by condition
        $conditionCounts = (clone $activeItems)
            ->selectRaw('`condition`, COUNT(*) as total')
            ->groupBy('condition')
            ->pluck('total', 'condition');

        $conditionLabels = [
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
        ];

        $conditionData = collect($conditionLabels)->map(
            fn ($label, $condition) => $conditionCounts->get($condition, 0)
        )->values();

        $conditionChartLabels = array_values($conditionLabels);

        return view('user.dashboard', compact(
            'availableCount',
            'availableQuantity',
            'categoryCount',
            'totalInventoryCount',
            'unavailableCount',
            'inventories',
            'categoryLabels',
            'categoryData',
            'conditionChartLabels',
            'conditionData'
        ));

    })->name('user.dashboard');

    Route::get('/user/inventories/export/csv', [InventoryExportController::class, 'exportCsv'])
    ->name('user.inventories.export.csv');

    Route::get('/user/inventories/export/pdf', [InventoryExportController::class, 'exportPdf'])
    ->name('user.inventories.export.pdf');

    Route::get('/user/inventories', [InventoryController::class, 'userIndex'])
        ->name('user.inventories.index');

    Route::get('/user/inventories/{inventory}', [InventoryController::class, 'userShow'])
        ->name('user.inventories.show');

});
