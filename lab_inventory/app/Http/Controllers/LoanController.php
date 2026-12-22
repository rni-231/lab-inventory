<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    /**
     * Daftar peminjaman.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $loans = Loan::with([
            'user',
            'approver',
            'items.inventory',
        ])
            ->when(!$user->hasRole('admin'), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

    /**
     * Form pengajuan peminjaman.
     */
    public function create()
    {
        $inventories = Inventory::where('is_active', true)
            ->where('available_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('inventories'));
    }

    /**
     * Menyimpan pengajuan peminjaman.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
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
            ],
            'return_date' => [
                'required',
                'date',
                'after:loan_date',
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
            'loan_letter' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ]);

        $letterPath = null;

        if ($request->hasFile('loan_letter')) {
            $letterPath = $request->file('loan_letter')
                ->store('loan-letters', 'public');
        }

        try {
            DB::transaction(function () use ($data, $letterPath) {
                $loan = Loan::create([
                    'user_id' => auth()->id(),
                    'status' => 'pending',
                    'loan_date' => $data['loan_date'],
                    'return_date' => $data['return_date'],
                    'notes' => $data['notes'] ?? null,
                    'loan_letter_path' => $letterPath,
                ]);

                foreach ($data['items'] as $item) {
                    $inventory = Inventory::whereKey($item['inventory_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        !$inventory->is_active ||
                        $item['quantity'] > $inventory->available_quantity
                    ) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$inventory->name} tidak mencukupi.",
                        ]);
                    }

                    $loan->items()->create([
                        'inventory_id' => $inventory->id,
                        'quantity' => $item['quantity'],
                        'returned_quantity' => 0,
                        'condition_before' => $inventory->condition,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            if ($letterPath) {
                Storage::disk('public')->delete($letterPath);
            }

            throw $e;
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    /**
     * Menyetujui peminjaman.
     */
    public function approve(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            foreach ($lockedLoan->items as $item) {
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

            $lockedLoan->update([
                'status' => 'borrowed',
                'approver_id' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    /**
     * Menolak peminjaman.
     */
    public function reject(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($loan, $data) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $lockedLoan->update([
                'status' => 'rejected',
                'approver_id' => auth()->id(),
                'notes' => $data['rejection_reason'],
            ]);
        });

        return back()->with('success', 'Pengajuan peminjaman ditolak.');
    }

    /**
     * Form pengembalian barang.
     */
    public function returnForm(Loan $loan)
    {
        abort_unless(
            in_array($loan->status, ['borrowed', 'partially_returned'], true),
            422,
            'Peminjaman ini tidak dapat dikembalikan.'
        );

        $loan->load(['user', 'items.inventory']);

        return view('loans.return', compact('loan'));
    }

    /**
     * Memproses pengembalian sebagian atau seluruh barang.
     */
    public function returnItem(StoreReturnRequest $request, Loan $loan)
    {
        // Validasi tambahan untuk memastikan setiap barang memiliki ID.
        // StoreReturnRequest yang sudah ada tetap digunakan.
        $data = Validator::make($request->all(), [
            'items' => ['required', 'array', 'min:1'],
            'items.*.loan_item_id' => [
                'required',
                'integer',
                'distinct',
                'exists:loan_items,id',
            ],
            'items.*.quantity' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'items.*.condition' => [
                'nullable',
                'in:baik,rusak_ringan,rusak_berat,dalam_perbaikan',
            ],
            'items.*.damage_notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
        ])->validate();

        $hasReturnQuantity = collect($data['items'])->contains(
            fn ($item) => (int) ($item['quantity'] ?? 0) > 0
        );

        if (!$hasReturnQuantity) {
            throw ValidationException::withMessages([
                'items' => 'Masukkan minimal satu jumlah barang yang dikembalikan.',
            ]);
        }

        DB::transaction(function () use ($data, $loan) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array(
                $lockedLoan->status,
                ['borrowed', 'partially_returned'],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman ini tidak dapat dikembalikan.',
                ]);
            }

            $return = LoanReturn::create([
                'loan_id' => $lockedLoan->id,
                'returned_by' => auth()->id(),
                'returned_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $itemData) {
                $quantity = (int) ($itemData['quantity'] ?? 0);

                if ($quantity < 1) {
                    continue;
                }

                $loanItem = $lockedLoan->items()
                    ->whereKey($itemData['loan_item_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$loanItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang tersebut bukan bagian dari peminjaman ini.',
                    ]);
                }

                $remaining = $loanItem->quantity
                    - $loanItem->returned_quantity;

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah pengembalian melebihi sisa pinjaman.',
                    ]);
                }

                $condition = $itemData['condition'] ?? null;

                if (!in_array(
                    $condition,
                    LoanReturnDetail::CONDITIONS,
                    true
                )) {
                    throw ValidationException::withMessages([
                        'items' => 'Kondisi barang tidak valid.',
                    ]);
                }

                $inventory = Inventory::whereKey($loanItem->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Simpan detail pengembalian.
                LoanReturnDetail::create([
                    'loan_return_id' => $return->id,
                    'loan_item_id' => $loanItem->id,
                    'quantity' => $quantity,
                    'condition' => $condition,
                    'damage_notes' => $itemData['damage_notes'] ?? null,
                ]);

                // Catat jumlah barang yang sudah dikembalikan.
                $loanItem->increment('returned_quantity', $quantity);

                // Perbarui stok berdasarkan kondisi barang.
                if ($condition === 'baik') {
                    $inventory->increment(
                        'available_quantity',
                        $quantity
                    );
                } elseif ($condition === 'rusak_ringan') {
                    $inventory->decrement('good_quantity', $quantity);
                    $inventory->increment('light_damage_quantity', $quantity);
                } elseif ($condition === 'rusak_berat') {
                    $inventory->decrement('good_quantity', $quantity);
                    $inventory->increment('heavy_damage_quantity', $quantity);
                } elseif ($condition === 'dalam_perbaikan') {
                    $inventory->decrement('good_quantity', $quantity);
                    $inventory->increment('repair_quantity', $quantity);
                }

                $inventory->refresh();

                // Total fisik mencakup semua kondisi barang.
                $inventory->update([
                    'total_quantity' =>
                        $inventory->good_quantity
                        + $inventory->light_damage_quantity
                        + $inventory->heavy_damage_quantity
                        + $inventory->repair_quantity,

                    'condition' => $this->summaryCondition($inventory),
                ]);
            }

            // Periksa apakah seluruh barang sudah dikembalikan.
            $allReturned = $lockedLoan->items()
                ->get()
                ->every(function ($item) {
                    return $item->returned_quantity >= $item->quantity;
                });

            $lockedLoan->update([
                'status' => $allReturned
                    ? 'returned'
                    : 'partially_returned',

                'actual_return_date' => $allReturned
                    ? now()
                    : null,
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengembalian barang berhasil dicatat.');
    }

    /**
     * Menampilkan riwayat peminjaman.
     */
    public function history(Request $request)
    {
        $user = auth()->user();

        $loans = Loan::with([
            'user',
            'approver',
            'items.inventory',
            'returns.details',
        ])
            ->when(!$user->hasRole('admin'), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->q;

                $query->whereHas('items.inventory', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('loan_date', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('loan_date', '<=', $request->date_to);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.history', compact('loans'));
    }

    /**
     * Detail peminjaman.
     */
    public function show(Loan $loan)
    {
        $user = auth()->user();

        abort_unless(
            $user->hasRole('admin') || $loan->user_id === $user->id,
            403
        );

        $loan->load([
            'user',
            'approver',
            'items.inventory',
            'returns.details',
        ]);

        return view('loans.show', compact('loan'));
    }

    /**
     * Mengunduh surat peminjaman.
     */
    public function downloadLetter(Loan $loan)
    {
        $user = auth()->user();

        abort_unless(
            $user->hasRole('admin') || $loan->user_id === $user->id,
            403
        );

        abort_unless(
            $loan->loan_letter_path &&
            Storage::disk('public')->exists($loan->loan_letter_path),
            404
        );

        return Storage::disk('public')->download(
            $loan->loan_letter_path
        );
    }

    /**
     * Ringkasan kondisi inventaris.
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
}
