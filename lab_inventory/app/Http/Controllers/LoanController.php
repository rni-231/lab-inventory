<?php

namespace App\Http\Controllers;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreReturnRequest;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use App\Http\Requests\StoreLoanRequest;

class LoanController extends Controller
{
 
    public function index(Request $request)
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

            $query->whereHas('items.inventory', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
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

        $loans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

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

        $loans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.history', compact('loans'));
    }

    // ==========================================
    // FORM PENGAJUAN PEMINJAMAN
    // ==========================================

    public function create()
    {
        $inventories = Inventory::where('is_active', true)
            ->where('available_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('inventories'));
    }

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

        try {
            DB::transaction(function () use ($validated, $filePath) {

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
                $loan = Loan::create([
                    'user_id' => auth()->id(),
                    'loan_date' => $validated['loan_date'],
                    'return_date' => $validated['return_date'],
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                    'loan_letter_path' => $filePath,
                ]);

                // Simpan barang yang diajukan.
                foreach ($validated['items'] as $item) {
                    $loan->items()->create([
                        'inventory_id' => $item['inventory_id'],
                        'quantity' => $item['quantity'],
                        'condition_before' => 'baik',
                    ]);
                }
            });

        } catch (\Throwable $e) {
            // Hapus surat jika transaksi database gagal.
            Storage::delete($filePath);

            throw $e;
        }

        return redirect()->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }



    // ==========================================
    // SETUJUI PEMINJAMAN
    // ==========================================

    public function approve(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($loan->status === 'pending', 422);

            foreach ($loan->items as $item) {
                $inventory = Inventory::whereKey($item->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($inventory->available_quantity < $item->quantity) {
                    abort(422, "Stok {$inventory->name} tidak mencukupi.");
                }

                $inventory->decrement(
                    'available_quantity',
                    $item->quantity
                );
            }

            $loan->update([
                'status' => 'borrowed',
                'approver_id' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    // ==========================================
    // TOLAK PEMINJAMAN
    // ==========================================

    public function reject(Loan $loan)
    {
        abort_unless($loan->status === 'pending', 422);

        $loan->update([
            'status' => 'rejected',
            'approver_id' => auth()->id(),
        ]);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    // ==========================================
    // PROSES PENGEMBALIAN BARANG
    // ==========================================

    
    public function returnItem(StoreReturnRequest $request, Loan $loan)
    {
        DB::transaction(function () use ($request, $loan) {
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($loan->status, ['borrowed', 'partially_returned'])) {
                abort(422, 'Peminjaman tidak dapat diproses untuk pengembalian.');
            }

            $items = $loan->items()
                ->lockForUpdate()
                ->get();

            $submittedItems = $request->validated()['items'];

            $returnData = [];

            foreach ($items as $item) {
                $input = $submittedItems[$item->id] ?? null;

                if (!$input) {
                    continue;
                }

                $quantity = (int) ($input['quantity'] ?? 0);

                if ($quantity === 0) {
                    continue;
                }

                $remaining = $item->quantity - $item->returned_quantity;

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        "items.{$item->id}.quantity" =>
                            "Jumlah maksimal yang dapat dikembalikan adalah {$remaining}.",
                    ]);
                }

                $condition = $input['condition'];

                $returnData[] = [
                    'item' => $item,
                    'quantity' => $quantity,
                    'condition' => $condition,
                    'damage_notes' => $input['damage_notes'] ?? null,
                ];
            }

            if (empty($returnData)) {
                throw ValidationException::withMessages([
                    'items' => 'Tidak ada barang yang dipilih untuk dikembalikan.',
                ]);
            }

            // Buat catatan transaksi pengembalian.
            $return = LoanReturn::create([
                'loan_id' => $loan->id,
                'returned_by' => auth()->id(),
                'returned_at' => now(),
                'notes' => $request->validated()['notes'] ?? null,
            ]);

            foreach ($returnData as $data) {
                $item = $data['item'];
                $quantity = $data['quantity'];
                $condition = $data['condition'];

                // Simpan detail pengembalian.
                LoanReturnDetail::create([
                    'loan_return_id' => $return->id,
                    'loan_item_id' => $item->id,
                    'quantity' => $quantity,
                    'condition' => $condition,
                    'damage_notes' => $data['damage_notes'],
                ]);

                // Perbarui jumlah barang yang sudah dikembalikan.
                $item->increment('returned_quantity', $quantity);

                // Hanya barang berkondisi baik yang masuk stok tersedia.
                $inventory = Inventory::whereKey($item->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($condition === 'baik') {
                    $inventory->increment('available_quantity', $quantity);
                } else {
                    $inventory->increment('damaged_quantity', $quantity);
                }
            }

            // Periksa apakah seluruh barang sudah dikembalikan.
            $allReturned = $loan->items()
                ->whereColumn('returned_quantity', '<', 'quantity')
                ->doesntExist();

            if ($allReturned) {
                $loan->update([
                    'status' => 'returned',
                    'actual_return_date' => now()->toDateString(),
                ]);
            } else {
                $loan->update([
                    'status' => 'partially_returned',
                ]);
            }
        });

        $loan->refresh();

        if ($loan->status === 'returned') {
            return redirect()
                ->route('loans.index')
                ->with('success', 'Semua barang telah berhasil dikembalikan.');
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengembalian sebagian berhasil disimpan.');
    }

    public function show(Loan $loan)
    {
        // Users can only view their own borrowing requests
        abort_unless($loan->user_id === auth()->id(), 403);

        $loan->load([
            'user',
            'approver',
            'items.inventory',
        ]);

        return view('loans.show', compact('loan'));
    }

    public function downloadLetter(Loan $loan)
    {
        // Hanya pemilik pengajuan dan admin yang boleh mengakses surat.
        abort_unless(
            auth()->id() === $loan->user_id ||
            auth()->user()->hasRole('admin'),
            403
        );

        abort_unless(
            $loan->loan_letter_path &&
            Storage::exists($loan->loan_letter_path),
            404,
            'Surat peminjaman tidak ditemukan.'
        );

        return Storage::download($loan->loan_letter_path);
    }

    public function returnForm(Loan $loan)
    {
        abort_unless(
            in_array($loan->status, ['borrowed', 'partially_returned']),
            422,
            'Peminjaman ini tidak dapat diproses untuk pengembalian.'
        );

        $loan->load('user', 'items.inventory');

        return view('loans.return', compact('loan'));
    }
}
