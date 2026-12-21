<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // ==========================================
    // DAFTAR PEMINJAMAN
    // ==========================================

    public function index()
    {
        $query = Loan::with(['user', 'approver', 'items.inventory']);

        if (auth()->user()->hasAnyRole(['mahasiswa', 'dosen'])) {
            $query->where('user_id', auth()->id());
        }

        $loans = $query->latest()->paginate(10);

        return view('loans.index', compact('loans'));
    }

    // ==========================================
    // RIWAYAT PEMINJAMAN
    // ==========================================

    public function history()
    {
        $query = Loan::with(['user', 'approver', 'items.inventory']);

        // Mahasiswa dan dosen hanya melihat riwayat sendiri.
        // Admin dapat melihat seluruh riwayat.
        if (auth()->user()->hasAnyRole(['mahasiswa', 'dosen'])) {
            $query->where('user_id', auth()->id());
        }

        $loans = $query->latest()->paginate(10);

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventory_id' => [
                'required',
                'exists:inventories,id'
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1'
            ],
            'loan_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:loan_date'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $loan = Loan::create([
                'user_id' => auth()->id(),
                'loan_date' => $validated['loan_date'],
                'return_date' => $validated['return_date'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $loan->items()->create([
                    'inventory_id' => $item['inventory_id'],
                    'quantity' => $item['quantity'],
                    'condition_before' => 'baik',
                ]);
            }
        });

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

    public function returnItem(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($loan->status === 'borrowed', 422);

            foreach ($loan->items as $item) {
                $inventory = Inventory::whereKey($item->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $inventory->increment(
                    'available_quantity',
                    $item->quantity
                );
            }

            $loan->update([
                'status' => 'returned',
                'actual_return_date' => now()->toDateString(),
            ]);
        });

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }
}
