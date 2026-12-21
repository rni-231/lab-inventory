<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Inventory;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('inventories')
            ->orderBy('name')
            ->paginate(10);

        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(StoreLocationRequest $request)
    {
        $validated = $request->validated();

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function show(Location $location)
    {
        return redirect()->route('locations.edit', $location->id);
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(UpdateLocationRequest $request, Location $location)
    {
        $validated = $request->validated();

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        $isUsed = Inventory::where('location_id', $location->id)->exists();

        if ($isUsed) {
            return redirect()->route('locations.index')
                ->with('error', 'Lokasi tidak bisa dihapus karena masih digunakan oleh inventaris.');
        }

        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}