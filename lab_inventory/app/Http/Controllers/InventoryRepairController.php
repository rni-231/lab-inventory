<?php

namespace App\Http\Controllers;

use App\Http\Requests\RepairInventoryRequest;
use App\Models\Inventory;
use App\Models\InventoryRepair;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryRepairController extends Controller
{
    /**
     * Menampilkan barang yang rusak atau sedang diperbaiki.
     */
    public function index()
    {
        $inventories = Inventory::with(['category', 'location'])
            ->where(function ($query) {
                $query->where('light_damage_quantity', '>', 0)
                    ->orWhere('heavy_damage_quantity', '>', 0)
                    ->orWhere('repair_quantity', '>', 0);
            })
            ->orderBy('name')
            ->paginate(10);

        return view('inventories.damaged', compact('inventories'));
    }

    /**
     * Memproses perbaikan barang.
     */
    public function repair(
        RepairInventoryRequest $request,
        Inventory $inventory
    ) {
        $quantity = $request->validated()['quantity'];

        DB::transaction(function () use ($inventory, $quantity) {
            $lockedInventory = Inventory::whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            $totalDamaged =
                $lockedInventory->light_damage_quantity
                + $lockedInventory->heavy_damage_quantity
                + $lockedInventory->repair_quantity;

            if ($quantity > $totalDamaged) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah perbaikan melebihi jumlah barang rusak.',
                ]);
            }

            $remaining = $quantity;

            // Kurangi stok rusak ringan terlebih dahulu.
            $fromLight = min(
                $remaining,
                $lockedInventory->light_damage_quantity
            );

            $lockedInventory->decrement(
                'light_damage_quantity',
                $fromLight
            );

            $remaining -= $fromLight;

            // Jika masih ada, kurangi stok rusak berat.
            $fromHeavy = min(
                $remaining,
                $lockedInventory->heavy_damage_quantity
            );

            $lockedInventory->decrement(
                'heavy_damage_quantity',
                $fromHeavy
            );

            $remaining -= $fromHeavy;

            // Jika masih ada, kurangi stok dalam perbaikan.
            if ($remaining > 0) {
                $lockedInventory->decrement(
                    'repair_quantity',
                    $remaining
                );
            }

            // Barang yang selesai diperbaiki kembali menjadi baik.
            $lockedInventory->increment('good_quantity', $quantity);

            // Barang hasil perbaikan kembali tersedia untuk dipinjam.
            $lockedInventory->increment('available_quantity', $quantity);

            // Total inventaris tetap dihitung dari seluruh kondisi.
            $lockedInventory->refresh();

            $lockedInventory->update([
                'total_quantity' =>
                    $lockedInventory->good_quantity
                    + $lockedInventory->light_damage_quantity
                    + $lockedInventory->heavy_damage_quantity
                    + $lockedInventory->repair_quantity,

                'condition' => $this->summaryCondition(
                    $lockedInventory
                ),
            ]);

            // Simpan riwayat perbaikan.
            InventoryRepair::create([
                'inventory_id' => $lockedInventory->id,
                'repaired_by' => auth()->id(),
                'quantity' => $quantity,
            ]);
        });

        return redirect()
            ->route('admin.inventories.damaged')
            ->with(
                'success',
                "{$quantity} unit {$inventory->name} berhasil diperbaiki."
            );
    }

    /**
     * Menampilkan riwayat perbaikan.
     */
    public function history()
    {
        $repairs = InventoryRepair::with([
                'inventory',
                'repairedBy',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'inventories.repair-history',
            compact('repairs')
        );
    }

    /**
     * Menentukan kondisi ringkasan inventaris.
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
