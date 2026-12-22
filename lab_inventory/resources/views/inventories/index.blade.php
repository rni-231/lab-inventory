
@extends('layouts.app')

@section('title', 'Data Inventaris')

@section('content')
<div class="section-header">
    <h1>Data Inventaris</h1>
</div>

<div class="section-body">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        {{-- Header --}}
        <div class="card-header">
            <h4>Daftar Barang Laboratorium</h4>

            <div class="card-header-action">
                <a href="{{ route('inventories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
            </div>
        </div>

        <div class="card-body">

            {{-- PANEL FILTER --}}
            <div class="card card-light mb-4">
                <div class="card-header">
                    <h4>
                        <i class="fas fa-filter"></i>
                        Filter Inventaris
                    </h4>
                </div>

                <div class="card-body">

                    <form method="GET" action="{{ route('inventories.index') }}">

                        {{-- Pencarian --}}
                        <div class="form-group">
                            <label for="q">Cari Barang</label>
                            <input
                                type="text"
                                name="q"
                                id="q"
                                class="form-control"
                                placeholder="Cari nama atau kode barang..."
                                value="{{ $search ?? request('q') }}"
                            >
                        </div>

                        <div class="row">

                            {{-- Filter Kategori --}}
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label for="category">Kategori</label>

                                    <select
                                        name="category"
                                        id="category"
                                        class="form-control"
                                    >
                                        <option value="">Semua Kategori</option>

                                        @foreach($categories as $itemCategory)
                                            <option
                                                value="{{ $itemCategory->id }}"
                                                {{ (string) ($category ?? '') === (string) $itemCategory->id ? 'selected' : '' }}
                                            >
                                                {{ $itemCategory->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Filter Lokasi --}}
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label for="location">Lokasi</label>

                                    <select
                                        name="location"
                                        id="location"
                                        class="form-control"
                                    >
                                        <option value="">Semua Lokasi</option>

                                        @foreach($locations as $itemLocation)
                                            <option
                                                value="{{ $itemLocation->id }}"
                                                {{ (string) ($location ?? '') === (string) $itemLocation->id ? 'selected' : '' }}
                                            >
                                                {{ $itemLocation->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Filter Kondisi --}}
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label for="condition">Kondisi Barang</label>

                                    <select
                                        name="condition"
                                        id="condition"
                                        class="form-control"
                                    >
                                        <option value="">Semua Kondisi</option>

                                        <option
                                            value="baik"
                                            {{ ($condition ?? '') === 'baik' ? 'selected' : '' }}
                                        >
                                            Baik
                                        </option>

                                        <option
                                            value="rusak_ringan"
                                            {{ ($condition ?? '') === 'rusak_ringan' ? 'selected' : '' }}
                                        >
                                            Rusak Ringan
                                        </option>

                                        <option
                                            value="rusak_berat"
                                            {{ ($condition ?? '') === 'rusak_berat' ? 'selected' : '' }}
                                        >
                                            Rusak Berat
                                        </option>

                                        <option
                                            value="dalam_perbaikan"
                                            {{ ($condition ?? '') === 'dalam_perbaikan' ? 'selected' : '' }}
                                        >
                                            Dalam Perbaikan
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Filter Ketersediaan --}}
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label for="availability">Ketersediaan Stok</label>

                                    <select
                                        name="availability"
                                        id="availability"
                                        class="form-control"
                                    >
                                        <option value="">Semua Ketersediaan</option>

                                        <option
                                            value="tersedia"
                                            {{ ($availability ?? '') === 'tersedia' ? 'selected' : '' }}
                                        >
                                            Tersedia
                                        </option>

                                        <option
                                            value="habis"
                                            {{ ($availability ?? '') === 'habis' ? 'selected' : '' }}
                                        >
                                            Stok Habis
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Filter Status --}}
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label for="active_status">Status Inventaris</label>

                                    <select
                                        name="active_status"
                                        id="active_status"
                                        class="form-control"
                                    >
                                        <option value="">Semua Status</option>

                                        <option
                                            value="aktif"
                                            {{ ($activeStatus ?? '') === 'aktif' ? 'selected' : '' }}
                                        >
                                            Aktif
                                        </option>

                                        <option
                                            value="nonaktif"
                                            {{ ($activeStatus ?? '') === 'nonaktif' ? 'selected' : '' }}
                                        >
                                            Nonaktif
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Pengurutan Stok --}}
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label for="stock_sort">Urutkan Stok Tersedia</label>

                                    <select
                                        name="stock_sort"
                                        id="stock_sort"
                                        class="form-control"
                                    >
                                        <option
                                            value=""
                                            {{ ($stockSort ?? '') === '' ? 'selected' : '' }}
                                        >
                                            Terbaru
                                        </option>

                                        <option
                                            value="terendah"
                                            {{ ($stockSort ?? '') === 'terendah' ? 'selected' : '' }}
                                        >
                                            Stok Terendah
                                        </option>

                                        <option
                                            value="tertinggi"
                                            {{ ($stockSort ?? '') === 'tertinggi' ? 'selected' : '' }}
                                        >
                                            Stok Tertinggi
                                        </option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        {{-- Tombol Filter --}}
                        <div class="d-flex flex-wrap">
                            <button type="submit" class="btn btn-primary mr-2 mb-2">
                                <i class="fas fa-search"></i>
                                Terapkan Filter
                            </button>

                            <a
                                href="{{ route('inventories.index') }}"
                                class="btn btn-secondary mb-2"
                            >
                                <i class="fas fa-sync-alt"></i>
                                Reset Filter
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            {{-- INFORMASI HASIL --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <div class="mb-2">
                    <strong>
                        Total hasil:
                        {{ $inventories->total() }} barang
                    </strong>
                </div>
            </div>

            {{-- TABEL INVENTARIS --}}
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Total</th>
                            <th>Tersedia</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($inventories as $item)
                            <tr>
                                <td>
                                    {{ $inventories->firstItem() + $loop->index }}
                                </td>

                                {{-- Foto --}}
                                <td>
                                    @if($item->photo)
                                        <img
                                            src="{{ asset('storage/'.$item->photo) }}"
                                            alt="{{ $item->name }}"
                                            class="inventory-thumbnail"
                                        >
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>{{ $item->code }}</td>

                                <td>{{ $item->name }}</td>

                                <td>{{ $item->category->name ?? '-' }}</td>

                                <td>{{ $item->location->name ?? '-' }}</td>

                                <td>{{ $item->total_quantity }}</td>

                                <td>
                                    @if($item->available_quantity > 0)
                                        <span class="badge badge-success">
                                            {{ $item->available_quantity }}
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            0
                                        </span>
                                    @endif
                                </td>

                                {{-- Kondisi --}}
                                <td>
                                    @if($item->condition === 'baik')
                                        <span class="badge badge-success">
                                            Baik
                                        </span>
                                    @elseif($item->condition === 'rusak_ringan')
                                        <span class="badge badge-warning">
                                            Rusak Ringan
                                        </span>
                                    @elseif($item->condition === 'rusak_berat')
                                        <span class="badge badge-danger">
                                            Rusak Berat
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            {{ str_replace('_', ' ', ucfirst($item->condition ?? '-')) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Status Aktif --}}
                                <td>
                                    @if($item->is_active)
                                        <span class="badge badge-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <a
                                        href="{{ route('inventories.show', $item->id) }}"
                                        class="btn btn-info btn-sm mb-1"
                                    >
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('inventories.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm mb-1"
                                    >
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('inventories.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm mb-1"
                                        >
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <i class="fas fa-box-open fa-2x text-muted mb-2"></i>

                                    <p class="mb-0">
                                        Tidak ada barang inventaris yang sesuai dengan filter.
                                    </p>

                                    <a
                                        href="{{ route('inventories.index') }}"
                                        class="btn btn-sm btn-secondary mt-2"
                                    >
                                        Reset Filter
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $inventories->links() }}
            </div>

        </div>
    </div>
</div>

<style>
    .inventory-thumbnail {
        width: 100%;
        max-width: 80px;
        aspect-ratio: 1 / 1;
        height: auto;
        object-fit: cover;
        object-position: center;
        border-radius: 6px;
        display: block;
    }

    .card-light {
        border: 1px solid #e3e6f0;
    }

    .card-light .card-header {
        background-color: #f8f9fa;
    }

    .card-light .card-header h4 {
        font-size: 15px;
        margin-bottom: 0;
    }
</style>
@endsection
