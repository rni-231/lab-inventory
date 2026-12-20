<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'items.inventory'])
            ->when(auth()->user()->hasRole('peminjam'),
                fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.create', [
            'inventories' => Inventory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventory_id' => ['required', 'exists:inventories,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:borrow_date'],
            'note' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request) {
            $loan = Loan::create([
                'user_id' => auth()->id(),
                'code' => 'LN-' . strtoupper(Str::random(8)),
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->return_date,
                'status' => 'pending',
                'note' => $request->note,
            ]);

            foreach ($request->items as $item) {
                $loan->items()->create([
                    'inventory_id' => $item['inventory_id'],
                    'qty' => $item['qty'],
                ]);
            }
        });

        return redirect()->route('loans.index')
            ->with('success', 'Pengajuan peminjaman terkirim, menunggu approval.');
    }

    public function approve(Loan $loan)
    {
        abort_unless($loan->isPending(), 422, 'Status tidak valid.');

        DB::transaction(function () use ($loan) {
            foreach ($loan->items as $item) {
                $inventory = $item->inventory;

                if ($inventory->quantity < $item->qty) {
                    abort(422, "Stok {$inventory->name} tidak cukup.");
                }

                $inventory->decrement('quantity', $item->qty);
            }

            $loan->update([
                'status' => 'borrowed',
                'approved_by' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Loan $loan)
    {
        abort_unless($loan->isPending(), 422, 'Status tidak valid.');

        $loan->update(['status' => 'rejected', 'approved_by' => auth()->id()]);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function returnItem(Loan $loan)
    {
        abort_unless($loan->isBorrowed(), 422, 'Status tidak valid.');

        DB::transaction(function () use ($loan) {
            foreach ($loan->items as $item) {
                if ($item->returned_at) {
                    continue;
                }

                $item->inventory->increment('quantity', $item->qty);
                $item->update(['returned_at' => now()]);
            }

            $loan->update(['status' => 'returned']);
        });

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }
}
