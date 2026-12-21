<?php

namespace App\Http\Controllers;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
 
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'approver', 'items.inventory']);

        // Restrict mahasiswa and dosen to their own records
        if (auth()->user()->hasAnyRole(['mahasiswa', 'dosen'])) {
            $query->where('user_id', auth()->id());
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by equipment name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('items.inventory', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $loans = $query->latest()->paginate(10)->withQueryString();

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

            'notes' => ['nullable', 'string'],

            'loan_letter' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ]);

        // Simpan surat peminjaman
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

                    $inventory = $inventories->get(
                        $item['inventory_id']
                    );

                    // Pastikan inventaris tersedia.
                    if (!$inventory || !$inventory->is_active) {
                        throw ValidationException::withMessages([
                            "items.$index.inventory_id" =>
                                'Barang tidak aktif atau tidak ditemukan.',
                        ]);
                    }

                    // Pastikan jumlah stok mencukupi.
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
}
