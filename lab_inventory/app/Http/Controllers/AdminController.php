<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Loan;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),

            'locations' => Location::count(),

            'inventories' => Inventory::count(),

            'stock' => Inventory::sum('total_quantity'),

            'available' => Inventory::sum('available_quantity'),

            'pending' => Loan::where('status', 'pending')->count(),

            'approved' => Loan::whereIn('status', [
                'approved',
                'borrowed'
            ])->count(),

            'rejected' => Loan::where('status', 'rejected')->count(),

            'returned' => Loan::where('status', 'returned')->count(),

            'users' => User::count(),
        ];

        $recentLoans = Loan::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentLoans'
        ));
    }
}
