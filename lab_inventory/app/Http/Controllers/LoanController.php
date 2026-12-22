<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    /**
     * Kolom identitas yang mungkin tersedia pada tabel users.
     */
    private function identityColumns(): array
    {
        return collect([
            'nim',
            'nip',
            'nidn',
            'identity_number',
            'employee_number',
            'student_number',
        ])->filter(fn ($column) => Schema::hasColumn('users', $column))
          ->values()
          ->all();
    }

    /**
     * Query utama untuk daftar dan riwayat peminjaman.
     * Semua filter diterapkan secara bersamaan.
     */
    private function filteredLoansQuery(Request $request)
    {
        $user = auth()->user();

        return Loan::query()
            ->with([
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
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->whereHas('items.inventory', function ($inventoryQuery) use ($search) {
                    $inventoryQuery->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
                });
            })
            ->when(
                $user->hasRole('admin') && $request->filled('borrower'),
                function ($query) use ($request) {
                    $search = trim($request->borrower);
                    $identityColumns = $this->identityColumns();

                    $query->whereHas('user', function ($userQuery) use ($search, $identityColumns) {
                        $userQuery->where(function ($q) use ($search, $identityColumns) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");

                            foreach ($identityColumns as $column) {
                                $q->orWhere($column, 'like', "%{$search}%");
                            }
                        });
                    });
                }
            )
            ->when(
                $user->hasRole('admin') && $request->filled('borrower_type'),
                function ($query) use ($request) {
                    $query->whereHas('user.roles', function ($roleQuery) use ($request) {
                        $roleQuery->where('name', $request->borrower_type);
                    });
                }
            )
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('loan_date', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('loan_date', '<=', $request->date_to);
            });
    }

    /**
     * Menyiapkan data laporan untuk CSV/PDF.
     */
    private function reportData(Request $request)
    {
        $loans = $this->filteredLoansQuery($request)
            ->latest()
            ->get();

        $identityColumns = $this->identityColumns();

        return $loans->map(function ($loan) use ($identityColumns) {
            $borrower = $loan->user;
            $identity = '-';

            if ($borrower) {
                foreach ($identityColumns as $column) {
                    if (!empty($borrower->{$column})) {
                        $identity = $borrower->{$column};
                        break;
                    }
                }
            }

            $roles = $borrower && method_exists($borrower, 'getRoleNames')
                ? $borrower->getRoleNames()->implode(', ')
                : '-';

            return [
                'id' => $loan->id,
                'borrower' => $borrower->name ?? '-',
                'identity' => $identity,
                'borrower_type' => $roles ?: '-',
                'items' => $loan->items->map(function ($item) {
                    return ($item->inventory->name ?? 'Barang tidak ditemukan')
                        . ' (' . $item->quantity . ' unit)';
                })->implode('; '),
                'loan_date' => $loan->loan_date?->format('d-m-Y') ?? '-',
                'return_date' => $loan->return_date?->format('d-m-Y') ?? '-',
                'actual_return_date' => $loan->actual_return_date?->format('d-m-Y') ?? '-',
                'status' => $loan->status,
                'notes' => $loan->notes ?? '-',
            ];
        });
    }

    /**
     * Daftar peminjaman.
     */
    public function index(Request $request)
    {
        $loans = $this->filteredLoansQuery($request)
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
                'required', 'integer', 'distinct', 'exists:inventories,id',
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'loan_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after:loan_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'loan_letter' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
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

        return redirect()->route('loans.index')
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

                $inventory->decrement('available_quantity', $item->quantity);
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
        $data = Validator::make($request->all(), [
            'items' => ['required', 'array', 'min:1'],
            'items.*.loan_item_id' => [
                'required', 'integer', 'distinct', 'exists:loan_items,id',
            ],
            'items.*.quantity' => ['nullable', 'integer', 'min:0'],
            'items.*.condition' => [
                'nullable', 'in:baik,rusak_ringan,rusak_berat,dalam_perbaikan',
            ],
            'items.*.damage_notes' => ['nullable', 'string', 'max:1000'],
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

                $remaining = $loanItem->quantity - $loanItem->returned_quantity;

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah pengembalian melebihi sisa pinjaman.',
                    ]);
                }

                $condition = $itemData['condition'] ?? null;

                if (!in_array($condition, LoanReturnDetail::CONDITIONS, true)) {
                    throw ValidationException::withMessages([
                        'items' => 'Kondisi barang tidak valid.',
                    ]);
                }

                $inventory = Inventory::whereKey($loanItem->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                LoanReturnDetail::create([
                    'loan_return_id' => $return->id,
                    'loan_item_id' => $loanItem->id,
                    'quantity' => $quantity,
                    'condition' => $condition,
                    'damage_notes' => $itemData['damage_notes'] ?? null,
                ]);

                $loanItem->increment('returned_quantity', $quantity);

                if ($condition === 'baik') {
                    $inventory->increment('available_quantity', $quantity);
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

                $inventory->update([
                    'total_quantity' =>
                        $inventory->good_quantity +
                        $inventory->light_damage_quantity +
                        $inventory->heavy_damage_quantity +
                        $inventory->repair_quantity,
                    'condition' => $this->summaryCondition($inventory),
                ]);
            }

            $allReturned = $lockedLoan->items()
                ->get()
                ->every(fn ($item) => $item->returned_quantity >= $item->quantity);

            $lockedLoan->update([
                'status' => $allReturned ? 'returned' : 'partially_returned',
                'actual_return_date' => $allReturned ? now() : null,
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Pengembalian barang berhasil dicatat.');
    }

    /**
     * Menampilkan riwayat peminjaman.
     */
    public function history(Request $request)
    {
        $loans = $this->filteredLoansQuery($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.history', compact('loans'));
    }

    /**
     * Ekspor laporan peminjaman ke CSV.
     */
    public function exportCsv(Request $request)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $rows = $this->reportData($request);

        $filename = 'laporan-peminjaman-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'ID Peminjaman',
                'Nama Peminjam',
                'Identitas',
                'Jenis Peminjam',
                'Barang',
                'Tanggal Pinjam',
                'Tanggal Kembali',
                'Tanggal Pengembalian Aktual',
                'Status',
                'Catatan',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, array_values($row));
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Ekspor laporan peminjaman ke PDF.
     */
    public function exportPdf(Request $request)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $rows = $this->reportData($request);

        $pdf = Pdf::loadView('loans.report-pdf', [
            'rows' => $rows,
            'filters' => $request->only([
                'search',
                'status',
                'borrower',
                'borrower_type',
                'date_from',
                'date_to',
            ]),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-peminjaman-' . now()->format('Ymd-His') . '.pdf'
        );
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

        return Storage::disk('public')->download($loan->loan_letter_path);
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