<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
<<<<<<< HEAD
use Illuminate\Validation\ValidationException;
=======
use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36

class InventoryController extends Controller
{
    public function index()
    {
        $search = request('search');

        $inventories = Inventory::with(['category', 'location'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('inventories.index', compact(
            'inventories',
            'search'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('inventories.create', compact(
            'categories',
            'locations'
        ));
    }

    public function store(StoreInventoryRequest $request)
    {
        $data = $request->validated();

        $good = $data['good_quantity'];
        $light = $data['light_damage_quantity'];
        $heavy = $data['heavy_damage_quantity'];
        $repair = $data['repair_quantity'];

        $total = $good + $light + $heavy + $repair;

        if ($total < 1) {
            throw ValidationException::withMessages([
                'good_quantity' => 'Jumlah seluruh barang minimal harus 1.',
            ]);
        }

        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')
                ->store('inventories', 'public');
        }

        Inventory::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'location_id' => $data['location_id'],
            'description' => $data['description'] ?? null,

            // Perhitungan jumlah barang.
            'total_quantity' => $total,
            'available_quantity' => $good,
            'good_quantity' => $good,
            'light_damage_quantity' => $light,
            'heavy_damage_quantity' => $heavy,
            'repair_quantity' => $repair,

            // Kondisi ringkasan inventaris.
            'condition' => $this->summaryCondition(
                $good,
                $light,
                $heavy,
                $repair
            ),

            'photo' => $photo,
            'desc_state' => $data['desc_state'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('inventories.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Inventory $inventory)
    {
        $inventory->load(['category', 'location']);

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('inventories.create', compact(
            'inventory',
            'categories',
            'locations'
        ));
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $data = $request->validated();

        $good = $data['good_quantity'];
        $light = $data['light_damage_quantity'];
        $heavy = $data['heavy_damage_quantity'];
        $repair = $data['repair_quantity'];

        $total = $good + $light + $heavy + $repair;

        if ($total < 1) {
            throw ValidationException::withMessages([
                'good_quantity' => 'Jumlah seluruh barang minimal harus 1.',
            ]);
        }

        DB::transaction(function () use (
            $inventory,
            $data,
            $good,
            $light,
            $heavy,
            $repair,
            $total,
            $request
        ) {
            $lockedInventory = Inventory::whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung unit baik yang sedang dipinjam.
            $borrowedQuantity = max(
                0,
                $lockedInventory->good_quantity
                    - $lockedInventory->available_quantity
            );

            // Unit yang sedang dipinjam tidak boleh dihilangkan
            // dari jumlah unit baik.
            if ($good < $borrowedQuantity) {
                throw ValidationException::withMessages([
                    'good_quantity' =>
                        "Jumlah unit baik tidak boleh kurang dari {$borrowedQuantity}, karena unit tersebut sedang dipinjam.",
                ]);
            }

            $photo = $lockedInventory->photo;

            if ($request->hasFile('photo')) {
                $newPhoto = $request->file('photo')
                    ->store('inventories', 'public');

                if ($newPhoto) {
                    if ($photo) {
                        Storage::disk('public')->delete($photo);
                    }

                    $photo = $newPhoto;
                }
            }

            $lockedInventory->update([
                'code' => $data['code'],
                'name' => $data['name'],
                'category_id' => $data['category_id'],
                'location_id' => $data['location_id'],
                'description' => $data['description'] ?? null,

                // Jumlah total seluruh kondisi.
                'total_quantity' => $total,

                'good_quantity' => $good,
                'light_damage_quantity' => $light,
                'heavy_damage_quantity' => $heavy,
                'repair_quantity' => $repair,

                // Unit yang sedang dipinjam tetap dikurangi
                // dari stok yang tersedia.
                'available_quantity' => $good - $borrowedQuantity,

                'condition' => $this->summaryCondition(
                    $good,
                    $light,
                    $heavy,
                    $repair
                ),

                'photo' => $photo,
                'desc_state' => $data['desc_state'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);
        });

        return redirect()->route('inventories.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory)
    {
        if ($inventory->loanItems()->exists()) {
            return back()->with(
                'error',
                'Barang tidak bisa dihapus karena sudah memiliki riwayat peminjaman.'
            );
        }

        if ($inventory->photo) {
            Storage::disk('public')->delete($inventory->photo);
        }

        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    public function userIndex()
    {
        $search = request('search');

        $inventories = Inventory::with(['category', 'location'])
            ->where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when(request('category'), function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('user.inventories.index', compact(
            'inventories',
            'categories'
        ));
    }

    public function userShow(Inventory $inventory)
    {
        abort_unless($inventory->is_active, 404);

        $inventory->load(['category', 'location']);

        return view('user.inventories.show', compact('inventory'));
    }

    /**
     * Validasi data inventaris.
     */
    private function validated(
        Request $request,
        ?Inventory $inventory = null
    ): array {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('inventories', 'code')
                    ->ignore($inventory?->id),
            ],

<<<<<<< HEAD
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'location_id' => [
                'required',
                'integer',
                'exists:locations,id',
            ],

            'good_quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            'light_damage_quantity' => [
=======
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'total_quantity' => ['required', 'integer', 'min:1'],

            'condition' => [
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
                'required',
                'integer',
                'min:0',
            ],

            'heavy_damage_quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            'repair_quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            'photo' => [
                'nullable',
                'image',
                'max:2048',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'desc_state' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);
    }

    /**
     * Menentukan kondisi ringkasan inventaris.
     */
    private function summaryCondition(
        int $good,
        int $light,
        int $heavy,
        int $repair
    ): string {
        if ($good > 0) {
            return 'baik';
        }

        if ($light > 0) {
            return 'rusak_ringan';
        }

        if ($heavy > 0) {
            return 'rusak_berat';
        }

        if ($repair > 0) {
            return 'dalam_perbaikan';
        }

        return 'baik';
    }
}
