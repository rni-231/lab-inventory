<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
  public function index()
  {
  $stats = [
  'categories'  => DB::table('categories')->count(),
  'locations'  => DB::table('locations')->count(),
  'inventories' => DB::table('inventories')->count(),
  'loans'  => DB::table('loans')->count(),
  'pending'  => DB::table('loans')->where('status', 'pending')->count(),
  'users'  => DB::table('users')->count(),
  ];

  $recentLoans = DB::table('loans')
  ->leftJoin('users', 'users.id', '=', 'loans.user_id')
  ->select('loans.*', 'users.name as user_name')
  ->orderByDesc('loans.id')
  ->limit(5)
  ->get();

  return view('admin.dashboard', compact('stats', 'recentLoans'));
  }
}