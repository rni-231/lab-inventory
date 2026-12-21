<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    /**
     * Daftar peminjaman.
     */
    public function index(Request $request)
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

        $loans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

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

        try {
            DB::transaction(function () use ($validated, $letterPath) {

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
            Storage::disk('public')->delete($letterPath);
            throw $e;
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    /**
     * Menyetujui pengajuan peminjaman.
     */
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
