<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;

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

        return view('inventories.index', compact('inventories', 'search'));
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
            'total_quantity' => $data['total_quantity'],
            'available_quantity' => $data['total_quantity'],
            'condition' => $data['condition'],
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

        $borrowedQuantity = $inventory->total_quantity
            - $inventory->available_quantity;

        if ($data['total_quantity'] < $borrowedQuantity) {
            return back()->withInput()->withErrors([
                'total_quantity' => 'Jumlah total tidak boleh lebih kecil dari jumlah barang yang sedang dipinjam.',
            ]);
        }

        $photo = $inventory->photo;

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

        $inventory->update([
            'code' => $data['code'],
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'location_id' => $data['location_id'],
            'description' => $data['description'] ?? null,
            'total_quantity' => $data['total_quantity'],
            'available_quantity' => $data['total_quantity'] - $borrowedQuantity,
            'condition' => $data['condition'],
            'photo' => $photo,
            'desc_state' => $data['desc_state'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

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

            'name' => ['required', 'string', 'max:150'],
<<<<<<< HEAD
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'total_quantity' => ['required', 'integer', 'min:1'],
=======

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

            'total_quantity' => [
                'required',
                'integer',
                'min:1',
            ],

>>>>>>> 7a46536d7a7c4a75049413b0a4d69827feeab7e8
            'condition' => [
                'required',
                Rule::in(['baik', 'rusak_ringan', 'rusak_berat']),
            ],

            'photo' => ['nullable', 'image', 'max:2048'],

            'description' => ['nullable', 'string'],

            'desc_state' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
