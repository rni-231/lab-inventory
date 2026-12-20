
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

    <div class="text-right mb-3">
        <a href="{{ route('user.inventories.export.csv') }}"
        class="btn btn-success">
            <i class="fas fa-file-csv"></i>
            Export CSV
        </a>
        <a href="{{ route('user.inventories.export.pdf') }}"
        class="btn btn-danger">
            <i class="fas fa-file-pdf"></i>
            Export PDF
        </a>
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


        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Equipment Types</h4>
                    </div>
                    <div class="card-body">
                        {{ $totalInventoryCount }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Unavailable Equipment Types</h4>
                    </div>
                    <div class="card-body">
                        {{ $unavailableCount }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Inventory Charts --}}
    <div class="row">

        {{-- Inventory by Category --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4>Inventory by Category</h4>
                </div>

                <div class="card-body">
                    @if ($categoryData->sum() > 0)
                        <canvas id="categoryChart"></canvas>
                    @else
                        <p class="text-muted text-center mb-0">
                            No category data available yet.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Inventory by Condition --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4>Inventory by Condition</h4>
                </div>

                <div class="card-body">
                    @if ($conditionData->sum() > 0)
                        <canvas id="conditionChart"></canvas>
                    @else
                        <p class="text-muted text-center mb-0">
                            No condition data available yet.
                        </p>
                    @endif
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

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Inventory by Category
            const categoryCanvas = document.getElementById('categoryChart');

            if (categoryCanvas) {
                new Chart(categoryCanvas, {
                    type: 'bar',
                    data: {
                        labels: @json($categoryLabels),
                        datasets: [{
                            label: 'Equipment Types',
                            data: @json($categoryData),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // Inventory by Condition
            const conditionCanvas = document.getElementById('conditionChart');

            if (conditionCanvas) {
                new Chart(conditionCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($conditionChartLabels),
                        datasets: [{
                            data: @json($conditionData),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

        });
    </script>


@endsection
