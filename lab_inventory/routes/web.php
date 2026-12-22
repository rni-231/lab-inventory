
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryExportController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\InventoryRepairController;
use App\Http\Controllers\LabClearanceCertificateController;

use App\Models\Inventory;
use App\Models\Category;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::get('/', function () {
    return view('welcome');
});

// PENGAJUAN PEMINJAMAN TANPA LOGIN

Route::get('/loans/create', [LoanController::class, 'create'])
    ->name('loans.create');

Route::post('/loans', [LoanController::class, 'store'])
    ->name('loans.store');

// DOWNLOAD TEMPLATE SURAT PEMINJAMAN

Route::get('/loans/template', function () {
    $html = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Template Surat Peminjaman</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            margin: 40px;
        }
        h2 {
            text-align: center;
            text-decoration: underline;
        }
        p {
            line-height: 1.6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            padding: 6px;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <h2>SURAT PERMOHONAN PEMINJAMAN INVENTARIS</h2>

    <p>Nomor: ....................................................</p>
    <p>Lampiran: ................................................</p>
    <p>Perihal: Permohonan Peminjaman Inventaris</p>

    <p>
        Kepada Yth.<br>
        Pengelola Laboratorium<br>
        Di Tempat
    </p>

    <p>Dengan hormat,</p>
    <p>Saya yang bertanda tangan di bawah ini:</p>

    <table>
        <tr>
            <td width="35%">Nama</td>
            <td>: ........................................</td>
        </tr>
        <tr>
            <td>Nomor Induk (NIM/NIP/NIDN)</td>
            <td>: ........................................</td>
        </tr>
        <tr>
            <td>Program Studi / Bagian</td>
            <td>: ........................................</td>
        </tr>
        <tr>
            <td>Nomor Telepon</td>
            <td>: ........................................</td>
        </tr>
    </table>

    <p>
        Dengan ini mengajukan permohonan peminjaman inventaris
        laboratorium dengan rincian sebagai berikut:
    </p>

    <table border="1">
        <tr>
            <th>No.</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Keperluan</th>
        </tr>
        <tr>
            <td>1.</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>2.</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>3.</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <p>Tanggal Peminjaman: ....................................</p>
    <p>Tanggal Pengembalian: ..................................</p>

    <p>
        Demikian permohonan ini saya sampaikan. Saya bersedia
        menjaga dan mengembalikan inventaris sesuai ketentuan
        yang berlaku. Atas perhatian dan persetujuannya,
        saya ucapkan terima kasih.
    </p>

    <br>

    <table>
        <tr>
            <td width="50%">
                Mengetahui,<br>
                Pengelola Laboratorium<br><br><br><br>
                (....................................)
            </td>
            <td>
                Hormat saya,<br>
                Peminjam<br><br><br><br>
                (....................................)
            </td>
        </tr>
    </table>
</body>
</html>
HTML;

    return response($html, 200, [
        'Content-Type' => 'application/msword; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="template-surat-peminjaman.doc"',
    ]);
})->name('loans.template');

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// LOAN ROUTES
// ADMIN, MAHASISWA, DOSEN
// ==========================================

Route::middleware(['auth', 'role:admin|mahasiswa|dosen'])->group(function () {

    Route::get('/loans', [LoanController::class, 'index'])
        ->name('loans.index');

    Route::get('/loans/history', [LoanController::class, 'history'])
        ->name('loans.history');

    Route::get('/loans/{loan}', [LoanController::class, 'show'])
        ->name('loans.show');

    Route::get('/loans/{loan}/letter', [LoanController::class, 'downloadLetter'])
        ->name('loans.letter');
});

// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // DASHBOARD ADMIN

    Route::get('/admin/dashboard', function () {
        $stats = [
            'categories' => DB::table('categories')->count(),
            'locations' => DB::table('locations')->count(),
            'inventories' => DB::table('inventories')->count(),

            'stock' => DB::table('inventories')->sum('total_quantity'),
            'available' => DB::table('inventories')->sum('available_quantity'),

            'pending' => DB::table('loans')->where('status', 'pending')->count(),

            'approved' => DB::table('loans')
                ->whereIn('status', ['approved', 'borrowed'])
                ->count(),

            'rejected' => DB::table('loans')->where('status', 'rejected')->count(),

            'partially_returned' => DB::table('loans')
                ->where('status', 'partially_returned')
                ->count(),

            'returned' => DB::table('loans')->where('status', 'returned')->count(),

            'users' => DB::table('users')->count(),
        ];

        // RIWAYAT PEMINJAMAN TERBARU
        // borrower_name untuk peminjam tamu
        // user_name untuk pengguna yang login

        $recentLoans = DB::table('loans')
            ->leftJoin('users', 'loans.user_id', '=', 'users.id')
            ->select(
                'loans.id',
                'loans.borrower_name',
                'users.name as user_name',
                'loans.loan_date',
                'loans.return_date',
                'loans.status'
            )
            ->orderByDesc('loans.created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLoans'));
    })->name('admin.dashboard');

    // ======================================
    // SURAT BEBAS LABORATORIUM (E.9)
    // ======================================

    Route::get('/admin/lab-clearance', [
        LabClearanceCertificateController::class,
        'index'
    ])->name('admin.lab-clearance.index');

    Route::post('/admin/lab-clearance/{user}', [
        LabClearanceCertificateController::class,
        'store'
    ])->name('admin.lab-clearance.store');

    Route::get('/admin/lab-clearance/{certificate}/download', [
        LabClearanceCertificateController::class,
        'download'
    ])->name('admin.lab-clearance.download');

    // EKSPOR LAPORAN PEMINJAMAN

    Route::get('/admin/loans/export/csv', [LoanController::class, 'exportCsv'])
        ->name('admin.loans.export.csv');

    Route::get('/admin/loans/export/pdf', [LoanController::class, 'exportPdf'])
        ->name('admin.loans.export.pdf');

    // CRUD KATEGORI

    Route::resource('categories', CategoryController::class);

    // CRUD LOKASI

    Route::resource('locations', LocationController::class);

    // CRUD INVENTARIS

    Route::resource('inventories', InventoryController::class);

    // CRUD PENGGUNA

    Route::resource('users', UserController::class);

    // PERSETUJUAN PEMINJAMAN

    Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])
        ->name('loans.approve');

    // PENOLAKAN PEMINJAMAN

    Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])
        ->name('loans.reject');

    // PENGEMBALIAN BARANG

    Route::get('/loans/{loan}/return', [LoanController::class, 'returnForm'])
        ->name('loans.return.form');

    Route::post('/loans/{loan}/return', [LoanController::class, 'returnItem'])
        ->name('loans.return');

    // MANAJEMEN PERBAIKAN INVENTARIS

    Route::get('/admin/inventories/damaged', [InventoryRepairController::class, 'index'])
        ->name('admin.inventories.damaged');

    Route::post('/admin/inventories/{inventory}/repair', [InventoryRepairController::class, 'repair'])
        ->name('admin.inventories.repair');

    Route::get('/admin/inventories/repair-history', [InventoryRepairController::class, 'history'])
        ->name('admin.inventories.repair-history');
});

// ==========================================
// MAHASISWA DAN DOSEN ROUTES
// ==========================================

Route::middleware(['auth', 'role:mahasiswa|dosen'])->group(function () {

    // DASHBOARD USER

    Route::get('/user/dashboard', function () {
        $activeItems = Inventory::where('is_active', true);

        $availableItems = (clone $activeItems)
            ->where('available_quantity', '>', 0);

        $availableCount = (clone $availableItems)->count();

        $availableQuantity = (clone $availableItems)
            ->sum('available_quantity');

        $totalInventoryCount = (clone $activeItems)->count();

        $unavailableCount = (clone $activeItems)
            ->where('available_quantity', '<=', 0)
            ->count();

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

        $conditionCounts = (clone $activeItems)
            ->selectRaw('`condition`, COUNT(*) as total')
            ->groupBy('condition')
            ->pluck('total', 'condition');

        $conditionLabels = [
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'dalam_perbaikan' => 'Dalam Perbaikan',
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

    // EXPORT INVENTARIS CSV

    Route::get('/user/inventories/export/csv', [InventoryExportController::class, 'exportCsv'])
        ->name('user.inventories.export.csv');

    // EXPORT INVENTARIS PDF

    Route::get('/user/inventories/export/pdf', [InventoryExportController::class, 'exportPdf'])
        ->name('user.inventories.export.pdf');

    // DAFTAR INVENTARIS USER

    Route::get('/user/inventories', [InventoryController::class, 'userIndex'])
        ->name('user.inventories.index');

    // DETAIL INVENTARIS USER

    Route::get('/user/inventories/{inventory}', [InventoryController::class, 'userShow'])
        ->name('user.inventories.show');
});
