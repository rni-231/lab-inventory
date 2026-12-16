<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * Display the inventory catalogue for users.
     */
    public function userIndex(Request $request): View
    {
        $query = Inventory::with(['category', 'location'])
            ->where('is_active', true);

        // Search by inventory name or code
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $inventories = $query->latest()->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('user.inventories.index', compact(
            'inventories',
            'categories'
        ));
    }

    /**
     * Display inventory details.
     */
    public function userShow(Inventory $inventory): View
    {
        abort_unless($inventory->is_active, 404);

        $inventory->load(['category', 'location']);

        return view('user.inventories.show', compact('inventory'));
    }
}
