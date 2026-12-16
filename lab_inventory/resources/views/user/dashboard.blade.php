
@extends('layouts.app')

@section('title', 'User Dashboard')

@section('page-title', 'Dashboard')

@section('content')

    {{-- Welcome --}}
    <div class="card">
        <div class="card-body">
            <h4>Welcome, {{ Auth::user()->name }}!</h4>

            @if (Auth::user()->hasRole('mahasiswa'))
                <p class="mb-0">
                    Mahasiswa | NIM: {{ Auth::user()->nim ?? '-' }}
                </p>
            @elseif (Auth::user()->hasRole('dosen'))
                <p class="mb-0">Dosen</p>
            @endif
        </div>
    </div>

    {{-- Inventory Statistics --}}
    <div class="row">

        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-box"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Available Equipment Types</h4>
                    </div>
                    <div class="card-body">
                        {{ $availableCount }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-cubes"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Available Quantity</h4>
                    </div>
                    <div class="card-body">
                        {{ $availableQuantity }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Categories</h4>
                    </div>
                    <div class="card-body">
                        {{ $categoryCount }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Recently Available Equipment --}}
    <div class="card">
        <div class="card-header">
            <h4>Recently Available Equipment</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Equipment Name</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Available Quantity</th>
                            <th>Condition</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($inventories as $inventory)
                            <tr>
                                <td>{{ $inventory->code }}</td>
                                <td>{{ $inventory->name }}</td>
                                <td>{{ $inventory->category->name }}</td>
                                <td>{{ $inventory->location->name }}</td>
                                <td>{{ $inventory->available_quantity }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $inventory->condition)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    No available equipment found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Logout --}}
    <div class="text-right mb-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>

@endsection
