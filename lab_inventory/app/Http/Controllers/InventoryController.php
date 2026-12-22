<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    /**
     * Daftar inventaris Admin dengan seluruh filter.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $category = $request->query('category');
        $location = $request->query('location');
        $condition = $request->query('condition');
        $availability = $request->query('availability');
        $activeStatus = $request->query('active_status');
        $stockSort = $request->query('stock_sort');

        $inventories = Inventory::with(['category', 'location'])

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })

            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })

            ->when($location, function ($query) use ($location) {
                $query->where('location_id', $location);
            })

            ->when($condition, function ($query) use ($condition) {
                switch ($condition) {
                    case 'baik':
                        $query->where('good_quantity', '>', 0);
                        break;

                    case 'rusak_ringan':
                        $query->where('light_damage_quantity', '>', 0);
                        break;

                    case 'rusak_berat':
                        $query->where('heavy_damage_quantity', '>', 0);
                        break;

                    case 'dalam_perbaikan':
                        $query->where('repair_quantity', '>', 0);
                        break;
                }
            })

            ->when($availability, function ($query) use ($availability) {
                if ($availability === 'tersedia') {
                    $query->where('available_quantity', '>', 0);
                } elseif ($availability === 'habis') {
                    $query->where('available_quantity', '<=', 0);
                }
            })

            ->when(
                $activeStatus !== null && $activeStatus !== '',
                function ($query) use ($activeStatus) {
                    if ($activeStatus === 'aktif') {
                        $query->where('is_active', true);
                    } elseif ($activeStatus === 'nonaktif') {
                        $query->where('is_active', false);
                    }
                }
            )

            ->when($stockSort === 'terendah', function ($query) {
                $query->orderBy('available_quantity', 'asc');
            })

            ->when($stockSort === 'tertinggi', function ($query) {
                $query->orderBy('available_quantity', 'desc');
            })

            ->when(
                !in_array($stockSort, ['terendah', 'tertinggi'], true),
                function ($query) {
                    $query->latest();
                }
            )

            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('inventories.index', compact(
            'inventories',
            'search',
            'categories',
            'locations',
            'category',
            'location',
            'condition',
            'availability',
            'activeStatus',
            'stockSort'
        ));
    }

    /**
     * Form tambah inventaris.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('inventories.create', compact(
            'categories',
            'locations'
        ));
    }

    /**
     * Simpan inventaris baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $validated['total_quantity'] =
            $validated['good_quantity']
            + $validated['light_damage_quantity']
            + $validated['heavy_damage_quantity']
            + $validated['repair_quantity'];

        $validated['available_quantity'] =
            $validated['good_quantity'];

        $validated['condition'] =
            $this->summaryCondition($validated);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('inventories', 'public');
        }

        Inventory::create($validated);

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    /**
     * Detail inventaris Admin.
     */
    public function show(Inventory $inventory)
    {
        $inventory->load(['category', 'location']);

        return view('inventories.show', compact('inventory'));
    }

    /**
     * Form edit inventaris.
     */
    public function edit(Inventory $inventory)
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('inventories.create', compact(
            'inventory',
            'categories',
            'locations'
        ));
    }

    /**
     * Perbarui inventaris.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $validated = $this->validated($request, $inventory->id);

        DB::transaction(function () use (
            $request,
            $inventory,
            $validated
        ) {
            $inventory = Inventory::whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung jumlah barang baik yang sedang dipinjam.
            $borrowed = max(
                0,
                $inventory->good_quantity
                - $inventory->available_quantity
            );

            // Stok baik tidak boleh lebih kecil dari barang dipinjam.
            if ($validated['good_quantity'] < $borrowed) {
                throw ValidationException::withMessages([
                    'good_quantity' =>
                        'Jumlah barang baik tidak boleh lebih kecil dari jumlah barang yang sedang dipinjam (' . $borrowed . ').',
                ]);
            }

            // Stok tersedia = stok baik - stok dipinjam.
            $validated['available_quantity'] =
                $validated['good_quantity'] - $borrowed;

            // Menghitung total seluruh kondisi barang.
            $validated['total_quantity'] =
                $validated['good_quantity']
                + $validated['light_damage_quantity']
                + $validated['heavy_damage_quantity']
                + $validated['repair_quantity'];

            $validated['condition'] =
                $this->summaryCondition($validated);

            // Mengganti foto jika ada foto baru.
            if ($request->hasFile('photo')) {
                if ($inventory->photo) {
                    Storage::disk('public')->delete(
                        $inventory->photo
                    );
                }

                $validated['photo'] = $request->file('photo')
                    ->store('inventories', 'public');
            }

            $inventory->update($validated);
        });

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    /**
     * Hapus inventaris.
     */
    public function destroy(Inventory $inventory)
    {
        if ($inventory->loanItems()->exists()) {
            return redirect()
                ->route('inventories.index')
                ->with(
                    'error',
                    'Inventaris tidak dapat dihapus karena memiliki riwayat peminjaman.'
                );
        }

        if ($inventory->photo) {
            Storage::disk('public')->delete($inventory->photo);
        }

        $inventory->delete();

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }

    /**
     * Katalog inventaris untuk Mahasiswa dan Dosen.
     */
    public function userIndex(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $inventories = Inventory::with(['category', 'location'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('user.inventories.index', compact(
            'inventories',
            'categories',
            'search'
        ));
    }

    /**
     * Detail inventaris untuk Mahasiswa dan Dosen.
     */
    public function userShow(Inventory $inventory)
    {
        $inventory->load(['category', 'location']);

        return view('user.inventories.show', compact(
            'inventory'
        ));
    }

    /**
     * Validasi data inventaris.
     */
    private function validated(Request $request, $id = null)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('inventories', 'code')->ignore($id),
            ],

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'location_id' => [
                'required',
                'exists:locations,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'good_quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            'light_damage_quantity' => [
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
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Total stok dari seluruh kondisi harus minimal 1.
        $total = (int) $validated['good_quantity']
            + (int) $validated['light_damage_quantity']
            + (int) $validated['heavy_damage_quantity']
            + (int) $validated['repair_quantity'];

        if ($total < 1) {
            throw ValidationException::withMessages([
                'good_quantity' =>
                    'Total jumlah inventaris minimal harus 1.',
            ]);
        }

        return $validated;
    }

    /**
     * Menentukan kondisi umum inventaris.
     *
     * Mengikuti ENUM database:
     * baik, rusak_ringan, rusak_berat.
     */
    private function summaryCondition(array $data)
    {
        $good = (int) $data['good_quantity'];
        $light = (int) $data['light_damage_quantity'];
        $heavy = (int) $data['heavy_damage_quantity'];

        // Prioritaskan rusak berat jika ada.
        if ($heavy > 0) {
            return 'rusak_berat';
        }

        // Jika tidak ada rusak berat, cek rusak ringan.
        if ($light > 0) {
            return 'rusak_ringan';
        }

        // Jika tidak ada barang baik, gunakan nilai default ENUM.
        if ($good === 0) {
            return 'baik';
        }

        return 'baik';
    }
}
