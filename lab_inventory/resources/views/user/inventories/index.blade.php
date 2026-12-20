@extends('layouts.app')

@section('title', 'Katalog Inventaris')

@section('page-title', 'Katalog Inventaris')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Daftar Inventaris Laboratorium</h4>
    </div>

    <div class="card-body">

        {{-- Search and category filter --}}
        <form action="{{ route('user.inventories.index') }}"
              method="GET"
              class="mb-4">

            <div class="row">

                <div class="col-md-6 mb-2">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau kode alat..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4 mb-2">
                    <select name="category" class="form-control">
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        Cari
                    </button>
                </div>

            </div>
        </form>

        {{-- Inventory list --}}
        @if ($inventories->count() > 0)

            <div class="row">

                @foreach ($inventories as $inventory)

                    <div class="col-md-4 mb-4">
                        <div class="card card-primary h-100">

                            @if ($inventory->photo)
                                <img
                                    src="{{ asset('storage/' . $inventory->photo) }}"
                                    class="card-img-top"
                                    alt="{{ $inventory->name }}"
                                    style="height: 180px; object-fit: cover;"
                                >
                            @endif

                            <div class="card-body">

                                <h5>{{ $inventory->name }}</h5>

                                <p class="text-muted mb-1">
                                    Kode: {{ $inventory->code }}
                                </p>

                                <p class="mb-1">
                                    Kategori:
                                    {{ $inventory->category->name ?? '-' }}
                                </p>

                                <p class="mb-1">
                                    Lokasi:
                                    {{ $inventory->location->name ?? '-' }}
                                </p>

                                <p class="mb-3">
                                    Tersedia:
                                    {{ $inventory->available_quantity }}
                                </p>

                                <a
                                    href="{{ route('user.inventories.show', $inventory->id) }}"
                                    class="btn btn-outline-primary btn-sm"
                                >
                                    Lihat Detail
                                </a>

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

            <div class="mt-3">
                {{ $inventories->links() }}
            </div>

        @else

            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>

                <h5>Inventaris Tidak Ditemukan</h5>

                <p class="text-muted">
                    Belum ada inventaris yang tersedia atau tidak ada hasil
                    yang sesuai dengan pencarian.
                </p>
            </div>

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

@endsection
