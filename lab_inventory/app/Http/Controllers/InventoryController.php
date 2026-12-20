<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
  public function index()
  {
  $search = request('q');
  $items = Inventory::with(['category', 'location'])
  ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
  ->orWhere('code', 'like', "%{$search}%"))
  ->latest()
  ->paginate(10)
  ->withQueryString();

  return view('inventories.index', compact('items', 'search'));
  }

  public function create()
  {
  return view('inventories.create', [
  'categories' => Category::orderBy('name')->get(),
  'locations' => Location::orderBy('name')->get(),
  ]);
  }

  public function store(Request $request)
  {
  $data = $this->validated($request);

  if ($request->hasFile('image')) {
  $data['image'] = $request->file('image')->store('inventories', 'public');
  }

  Inventory::create($data);

  return redirect()->route('inventories.index')
  ->with('success', 'Barang berhasil ditambahkan.');
  }

  public function edit(Inventory $inventory)
  {
  return view('inventories.edit', [
  'inventory' => $inventory,
  'categories' => Category::orderBy('name')->get(),
  'locations' => Location::orderBy('name')->get(),
  ]);
  }

  public function update(Request $request, Inventory $inventory)
  {
  $data = $this->validated($request);

  if ($request->hasFile('image')) {
  if ($inventory->image) {
  Storage::disk('public')->delete($inventory->image);
  }
  $data['image'] = $request->file('image')->store('inventories', 'public');
  }

  $inventory->update($data);

  return redirect()->route('inventories.index')
  ->with('success', 'Barang berhasil diperbarui.');
  }

  public function destroy(Inventory $inventory)
  {
  if ($inventory->image) {
  Storage::disk('public')->delete($inventory->image);
  }
  $inventory->delete();

  return redirect()->route('inventories.index')
  ->with('success', 'Barang berhasil dihapus.');
  }

  private function validated(Request $request): array
  {
  return $request->validate([
  'code' => ['required', 'string', 'max:50'],
  'name' => ['required', 'string', 'max:150'],
  'category_id' => ['required', 'exists:categories,id'],
  'location_id' => ['required', 'exists:locations,id'],
  'quantity' => ['required', 'integer', 'min:0'],
  'condition' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
  'image' => ['nullable', 'image', 'max:2048'],
  'description' => ['nullable', 'string'],
  ]);
  }
}