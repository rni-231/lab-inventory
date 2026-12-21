<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Http\Requests\RepairInventoryRequest;
use Illuminate\Support\Facades\DB;
use App\Models\InventoryRepair;

class InventoryRepairController extends Controller
{
    // Menampilkan daftar barang rusak.
    public function index()
    {
        $inventories = Inventory::with(['category', 'location'])
            ->where('damaged_quantity', '>', 0)
            ->orderBy('name')
            ->paginate(10);

        return view('inventories.damaged', compact('inventories'));
    }

    // Memproses perbaikan barang.
    
    public function repair(RepairInventoryRequest $request, Inventory $inventory)
    {
        $quantity = $request->validated()['quantity'];

        DB::transaction(function () use ($inventory, $quantity) {
            $inventory = Inventory::whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($quantity > $inventory->damaged_quantity) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Jumlah perbaikan melebihi jumlah barang yang rusak.',
                ]);
            }

            // Pindahkan stok dari rusak ke tersedia.
            $inventory->decrement('damaged_quantity', $quantity);
            $inventory->increment('available_quantity', $quantity);

            // Simpan riwayat perbaikan.
            InventoryRepair::create([
                'inventory_id' => $inventory->id,
                'repaired_by' => auth()->id(),
                'quantity' => $quantity,
            ]);
        });

        return redirect()
            ->route('admin.inventories.damaged')
            ->with('success', "{$quantity} unit {$inventory->name} berhasil diperbaiki.");
    }
    public function history()
    {
        $repairs = InventoryRepair::with(['inventory', 'repairedBy'])
            ->latest()
            ->paginate(10);

        return view('inventories.repair-history', compact('repairs'));
    }

}
