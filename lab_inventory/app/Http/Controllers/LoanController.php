<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
<<<<<<< HEAD
use App\Models\LoanItem;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
=======
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreReturnRequest;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use App\Http\Requests\StoreLoanRequest;
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36

class LoanController extends Controller
{
    /**
     * Daftar peminjaman.
     */
    public function index(Request $request)
    {
<<<<<<< HEAD
        $query = Loan::with([
            'user',
            'approver',
            'items.inventory',
        ]);

        if (!Auth::user()->hasRole('admin')) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
=======
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'approved',
                    'borrowed',
                    'rejected',
                    'partially_returned',
                    'returned',
                    'overdue',
                ]),
            ],
            'borrower' => ['nullable', 'string', 'max:255'],
            'borrower_type' => [
                'nullable',
                Rule::in(['mahasiswa', 'dosen']),
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $isAdmin = auth()->user()->hasRole('admin');

        $query = Loan::with(['user', 'approver', 'items.inventory']);

        // Users can only see their own borrowing records.
        if (!$isAdmin) {
            $query->where('user_id', auth()->id());
        }

        // Filter by status.
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        // Search inventory name or code.
        if (!empty($validated['search'])) {
            $search = $validated['search'];
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
<<<<<<< HEAD
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

=======
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Admin-only borrower search.
        if ($isAdmin && !empty($validated['borrower'])) {
            $borrower = $validated['borrower'];

            $query->whereHas('user', function ($q) use ($borrower) {
                $q->where('name', 'like', "%{$borrower}%")
                    ->orWhere('email', 'like', "%{$borrower}%")
                    ->orWhere('nim', 'like', "%{$borrower}%");
            });
        }

        // Admin-only borrower type.
        if ($isAdmin && !empty($validated['borrower_type'])) {
            $type = $validated['borrower_type'];

            $query->whereHas('user.roles', function ($q) use ($type) {
                $q->where('name', $type);
            });
        }

        // Date range.
        if (!empty($validated['date_from'])) {
            $query->whereDate('loan_date', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('loan_date', '<=', $validated['date_to']);
        }

>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
        $loans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

<<<<<<< HEAD
    /**
     * Riwayat peminjaman.
     */
    public function history(Request $request)
    {
        $query = Loan::with([
            'user',
            'approver',
            'items.inventory',
        ]);

        if (!Auth::user()->hasRole('admin')) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

=======
    // ==========================================
    // RIWAYAT PEMINJAMAN
    // ==========================================

    public function history(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'approved',
                    'borrowed',
                    'rejected',
                    'partially_returned',
                    'returned',
                    'overdue',
                ]),
            ],
            'borrower' => ['nullable', 'string', 'max:255'],
            'borrower_type' => [
                'nullable',
                Rule::in(['mahasiswa', 'dosen']),
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $isAdmin = auth()->user()->hasRole('admin');

        $query = Loan::with(['user', 'approver', 'items.inventory']);

        if (!$isAdmin) {
            $query->where('user_id', auth()->id());
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->whereHas('items.inventory', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($isAdmin && !empty($validated['borrower'])) {
            $borrower = $validated['borrower'];

            $query->whereHas('user', function ($q) use ($borrower) {
                $q->where('name', 'like', "%{$borrower}%")
                    ->orWhere('email', 'like', "%{$borrower}%")
                    ->orWhere('nim', 'like', "%{$borrower}%");
            });
        }

        if ($isAdmin && !empty($validated['borrower_type'])) {
            $type = $validated['borrower_type'];

            $query->whereHas('user.roles', function ($q) use ($type) {
                $q->where('name', $type);
            });
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate('loan_date', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('loan_date', '<=', $validated['date_to']);
        }

>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
        $loans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.history', compact('loans'));
    }

    /**
     * Form pengajuan peminjaman.
     */
    public function create()
    {
        $inventories = Inventory::where('is_active', true)
            ->where('available_quantity', '>', 0)
            ->with(['category', 'location'])
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('inventories'));
    }

<<<<<<< HEAD
    /**
     * Menyimpan pengajuan peminjaman.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventory_id' => [
                'required',
                'integer',
                'distinct',
                'exists:inventories,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'loan_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'return_date' => [
                'required',
                'date',
                'after:loan_date',
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
            'loan_letter' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ]);

        $letterPath = $request->file('loan_letter')
            ->store('loan-letters', 'public');
=======
    // ==========================================
    // SIMPAN PENGAJUAN PEMINJAMAN
    // ==========================================

    
    
    public function store(StoreLoanRequest $request)
    {
        $validated = $request->validated();

        // Simpan surat peminjaman.
        $filePath = $request->file('loan_letter')
            ->store('loan-letters');

        if (!$filePath) {
            throw ValidationException::withMessages([
                'loan_letter' => 'Gagal menyimpan surat peminjaman.',
            ]);
        }
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36

        try {
            DB::transaction(function () use ($validated, $letterPath) {

<<<<<<< HEAD
=======
                // Ambil inventaris dan kunci baris selama transaksi.
                $inventoryIds = collect($validated['items'])
                    ->pluck('inventory_id')
                    ->unique()
                    ->values();

                $inventories = Inventory::whereIn('id', $inventoryIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($validated['items'] as $index => $item) {
                    $inventory = $inventories->get($item['inventory_id']);

                    if (!$inventory || !$inventory->is_active) {
                        throw ValidationException::withMessages([
                            "items.$index.inventory_id" =>
                                'Barang tidak aktif atau tidak ditemukan.',
                        ]);
                    }

                    if ($item['quantity'] > $inventory->available_quantity) {
                        throw ValidationException::withMessages([
                            "items.$index.quantity" =>
                                "Stok {$inventory->name} tidak mencukupi. Stok tersedia: {$inventory->available_quantity}.",
                        ]);
                    }
                }

                // Buat pengajuan peminjaman.
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
                $loan = Loan::create([
                    'user_id' => Auth::id(),
                    'status' => 'pending',
                    'loan_date' => $validated['loan_date'],
                    'return_date' => $validated['return_date'],
                    'notes' => $validated['notes'] ?? null,
                    'loan_letter_path' => $letterPath,
                ]);

                foreach ($validated['items'] as $item) {

                    $inventory = Inventory::whereKey(
                        $item['inventory_id']
                    )->lockForUpdate()->firstOrFail();

                    if (!$inventory->is_active) {
                        throw ValidationException::withMessages([
                            'items' => "Barang {$inventory->name} sedang tidak aktif.",
                        ]);
                    }

                    if ($inventory->available_quantity < $item['quantity']) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$inventory->name} tidak mencukupi.",
                        ]);
                    }

                    // Stok baru dikurangi ketika admin menyetujui.
                    $loan->items()->create([
                        'inventory_id' => $inventory->id,
                        'quantity' => $item['quantity'],
                        'condition_before' => 'baik',
                        'returned_quantity' => 0,
                    ]);
                }
            });
        } catch (\Throwable $e) {
<<<<<<< HEAD
            Storage::disk('public')->delete($letterPath);
=======
            // Hapus surat jika transaksi database gagal.
            Storage::delete($filePath);

>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
            throw $e;
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

<<<<<<< HEAD
    /**
     * Menyetujui pengajuan peminjaman.
     */
=======


    // ==========================================
    // SETUJUI PEMINJAMAN
    // ==========================================

>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
    public function approve(Loan $loan)
    {
        DB::transaction(function () use ($loan) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'loan' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $items = LoanItem::where('loan_id', $loan->id)
                ->orderBy('inventory_id')
                ->lockForUpdate()
                ->get();

            foreach ($items as $item) {

                $inventory = Inventory::whereKey($item->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    !$inventory->is_active ||
                    $inventory->available_quantity < $item->quantity
                ) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$inventory->name} tidak mencukupi.",
                    ]);
                }

                $inventory->decrement(
                    'available_quantity',
                    $item->quantity
                );
            }

            $loan->update([
                'status' => 'borrowed',
                'approver_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Peminjaman berhasil disetujui.');
    }

    /**
     * Menolak pengajuan peminjaman.
     */
    public function reject(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($loan, $validated) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'loan' => 'Hanya pengajuan pending yang dapat ditolak.',
                ]);
            }

            $notes = trim(
                ($loan->notes ? $loan->notes . "\n\n" : '') .
                'Alasan penolakan: ' . $validated['rejection_reason']
            );

            $loan->update([
                'status' => 'rejected',
                'approver_id' => Auth::id(),
                'notes' => $notes,
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }

    /**
     * Form pengembalian.
     */
    public function returnForm(Loan $loan)
    {
        if (!in_array($loan->status, [
            'borrowed',
            'partially_returned',
        ])) {
            abort(403, 'Peminjaman ini tidak dapat dikembalikan.');
        }

        $loan->load([
            'user',
            'items.inventory',
        ]);

        return view('loans.return', compact('loan'));
    }

    /**
     * Memproses pengembalian sebagian atau seluruh barang.
     */
    public function returnItem(
        StoreReturnRequest $request,
        Loan $loan
    ) {
        $validated = $request->validated();

        DB::transaction(function () use ($loan, $validated) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($loan->status, [
                'borrowed',
                'partially_returned',
            ])) {
                throw ValidationException::withMessages([
                    'loan' => 'Peminjaman ini tidak dapat diproses pengembaliannya.',
                ]);
            }

            $loanItems = LoanItem::where('loan_id', $loan->id)
                ->orderBy('inventory_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $returnItems = [];

            // Validasi jumlah dan kondisi setiap barang.
            foreach ($validated['items'] as $loanItemId => $data) {

                $quantity = (int) ($data['quantity'] ?? 0);

                if ($quantity <= 0) {
                    continue;
                }

                $loanItem = $loanItems->get($loanItemId);

                if (!$loanItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang pengembalian tidak valid.',
                    ]);
                }

                $remaining = $loanItem->quantity -
                    $loanItem->returned_quantity;

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah pengembalian melebihi sisa barang yang dipinjam.',
                    ]);
                }

                $condition = $data['condition'] ?? null;

                if (!in_array($condition, LoanReturnDetail::CONDITIONS)) {
                    throw ValidationException::withMessages([
                        'items' => 'Kondisi barang pengembalian tidak valid.',
                    ]);
                }

                $returnItems[] = [
                    'loan_item' => $loanItem,
                    'quantity' => $quantity,
                    'condition' => $condition,
                    'damage_notes' => $data['damage_notes'] ?? null,
                ];
            }

            if (empty($returnItems)) {
                throw ValidationException::withMessages([
                    'items' => 'Masukkan minimal satu jumlah barang yang dikembalikan.',
                ]);
            }

            // Membuat catatan pengembalian.
            $loanReturn = LoanReturn::create([
                'loan_id' => $loan->id,
                'returned_by' => Auth::id(),
                'returned_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($returnItems as $data) {

                $loanItem = $data['loan_item'];
                $quantity = $data['quantity'];
                $condition = $data['condition'];

                $inventory = Inventory::whereKey($loanItem->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan jumlah unit baik mencukupi untuk barang yang dipinjam.
                if (
                    $condition !== 'baik' &&
                    $inventory->good_quantity < $quantity
                ) {
                    throw ValidationException::withMessages([
                        'stock' => "Jumlah barang baik {$inventory->name} tidak mencukupi.",
                    ]);
                }

                // Simpan riwayat detail pengembalian.
                LoanReturnDetail::create([
                    'loan_return_id' => $loanReturn->id,
                    'loan_item_id' => $loanItem->id,
                    'quantity' => $quantity,
                    'condition' => $condition,
                    'damage_notes' => $data['damage_notes'],
                ]);

                // Tambah jumlah yang sudah dikembalikan.
                $loanItem->increment(
                    'returned_quantity',
                    $quantity
                );

<<<<<<< HEAD
                if ($condition === 'baik') {

                    // Pastikan stok tersedia tidak melebihi jumlah unit baik.
                    if (
                        $inventory->available_quantity + $quantity >
                        $inventory->good_quantity
                    ) {
                        throw ValidationException::withMessages([
                            'stock' => "Pengembalian {$inventory->name} melebihi jumlah unit baik yang sedang dipinjam.",
                        ]);
                    }

                    // Barang baik kembali menjadi stok tersedia.
                    $inventory->increment(
                        'available_quantity',
                        $quantity
                    );

                } else {

                    // Barang rusak/perbaikan keluar dari jumlah barang baik.
                    $inventory->decrement(
                        'good_quantity',
                        $quantity
                    );

                    if ($condition === 'rusak_ringan') {

                        $inventory->increment(
                            'light_damage_quantity',
                            $quantity
                        );

                    } elseif ($condition === 'rusak_berat') {

                        $inventory->increment(
                            'heavy_damage_quantity',
                            $quantity
                        );

                    } elseif ($condition === 'dalam_perbaikan') {

                        $inventory->increment(
                            'repair_quantity',
                            $quantity
                        );
                    }
=======
                // Hanya barang berkondisi baik yang masuk stok tersedia.
                $inventory = Inventory::whereKey($item->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($condition === 'baik') {
                    $inventory->increment('available_quantity', $quantity);
                } else {
                    $inventory->increment('damaged_quantity', $quantity);
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
                }

                // Perbarui jumlah keseluruhan barang.
                $inventory->update([
                    'total_quantity' =>
                        $inventory->good_quantity +
                        $inventory->light_damage_quantity +
                        $inventory->heavy_damage_quantity +
                        $inventory->repair_quantity,

                    'condition' => $this->summaryCondition($inventory),
                ]);
            }

            // Cek apakah seluruh barang sudah dikembalikan.
            $allReturned = LoanItem::where('loan_id', $loan->id)
                ->whereColumn('returned_quantity', '<', 'quantity')
                ->doesntExist();

            $loan->update([
                'status' => $allReturned
                    ? 'returned'
                    : 'partially_returned',

                'actual_return_date' => $allReturned
                    ? now()->toDateString()
                    : null,
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengembalian barang berhasil dicatat.');
    }

    /**
     * Menentukan kondisi ringkas inventaris.
     */
    private function summaryCondition(Inventory $inventory): string
    {
        if ($inventory->good_quantity > 0) {
            return 'baik';
        }

        if ($inventory->light_damage_quantity > 0) {
            return 'rusak_ringan';
        }

        if ($inventory->heavy_damage_quantity > 0) {
            return 'rusak_berat';
        }

        if ($inventory->repair_quantity > 0) {
            return 'dalam_perbaikan';
        }

        return 'baik';
    }

    /**
     * Detail peminjaman.
     */
    public function show(Loan $loan)
    {
        if (
            !Auth::user()->hasRole('admin') &&
            $loan->user_id !== Auth::id()
        ) {
            abort(403);
        }

        $loan->load([
            'user',
            'approver',
            'items.inventory',
            'returns.returnedBy',
            'returns.details.loanItem.inventory',
        ]);

        return view('loans.show', compact('loan'));
    }

    /**
     * Download surat peminjaman.
     */
    public function downloadLetter(Loan $loan)
    {
        if (
            !Auth::user()->hasRole('admin') &&
            $loan->user_id !== Auth::id()
        ) {
            abort(403);
        }

        if (
            !$loan->loan_letter_path ||
            !Storage::disk('public')->exists($loan->loan_letter_path)
        ) {
            abort(404, 'File surat peminjaman tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $loan->loan_letter_path
        );
    }
}
