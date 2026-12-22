
@extends('layouts.app')

@section('title', 'Detail Inventaris')

@section('content')

<div class="section-header">
    <h1>Detail Inventaris</h1>
</div>

<div class="section-body">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <h4>Informasi Detail Barang</h4>

            <div class="card-header-action">
                <a href="{{ route('inventories.edit', $inventory->id) }}"
                   class="btn btn-warning">
                    <i class="fas fa-edit"></i>
                    Edit Barang
                </a>
            </div>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- Foto Barang --}}
                <div class="col-md-4 mb-4">
                    <div class="inventory-photo-wrapper">

                        @if($inventory->photo)
                            <img
                                src="{{ asset('storage/' . $inventory->photo) }}"
                                alt="{{ $inventory->name }}"
                                class="inventory-photo"
                            >
                        @else
                            <div class="no-photo">
                                <i class="fas fa-image fa-3x"></i>
                                <p class="mt-2 mb-0">Foto belum tersedia</p>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- Informasi Utama --}}
                <div class="col-md-8">

                    <h3 class="mb-3">
                        {{ $inventory->name }}
                    </h3>

                    <table class="table table-bordered">

                        <tr>
                            <th width="35%">Kode Barang</th>
                            <td>{{ $inventory->code ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Barang</th>
                            <td>{{ $inventory->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Kategori</th>
                            <td>{{ $inventory->category?->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Lokasi</th>
                            <td>
                                {{ $inventory->location?->name ?? '-' }}

                                @if($inventory->location?->building)
                                    - {{ $inventory->location->building }}
                                @endif

                                @if($inventory->location?->floor)
                                    - {{ $inventory->location->floor }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Status Inventaris</th>
                            <td>
                                @if($inventory->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

            <hr>

            {{-- Informasi Stok --}}
            <h5 class="mb-3">
                <i class="fas fa-boxes"></i>
                Informasi Stok Barang
            </h5>

            <div class="row">

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-total">
                        <h6>Total Barang</h6>
                        <h3>{{ $inventory->total_quantity ?? 0 }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-available">
                        <h6>Stok Tersedia</h6>
                        <h3>{{ $inventory->available_quantity ?? 0 }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-damaged">
                        <h6>Rusak Ringan</h6>
                        <h3>{{ $inventory->light_damage_quantity ?? 0 }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-heavy">
                        <h6>Rusak Berat</h6>
                        <h3>{{ $inventory->heavy_damage_quantity ?? 0 }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

            </div>

            <div class="row">

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-good">
                        <h6>Jumlah Kondisi Baik</h6>
                        <h3>{{ $inventory->good_quantity ?? 0 }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-repair">
                        <h6>Dalam Perbaikan</h6>
                        <h3>{{ $inventory->repair_quantity ?? 0 }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="stock-card stock-damaged">
                        <h6>Total Barang Rusak</h6>
                        <h3>{{ $inventory->damaged_quantity ?? (($inventory->light_damage_quantity ?? 0) + ($inventory->heavy_damage_quantity ?? 0)) }}</h3>
                        <small>Unit</small>
                    </div>
                </div>

            </div>

            <hr>

            {{-- Kondisi Barang --}}
            <h5 class="mb-3">
                <i class="fas fa-tools"></i>
                Kondisi Barang
            </h5>

            <table class="table table-bordered">

                <tr>
                    <th width="35%">Kondisi Utama</th>
                    <td>
                        @if($inventory->condition === 'baik')
                            <span class="badge badge-success">Baik</span>
                        @elseif($inventory->condition === 'rusak_ringan')
                            <span class="badge badge-warning">Rusak Ringan</span>
                        @elseif($inventory->condition === 'rusak_berat')
                            <span class="badge badge-danger">Rusak Berat</span>
                        @elseif($inventory->condition === 'dalam_perbaikan')
                            <span class="badge badge-info">Dalam Perbaikan</span>
                        @else
                            <span class="badge badge-secondary">
                                {{ str_replace('_', ' ', ucfirst($inventory->condition ?? '-')) }}
                            </span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Keterangan Kondisi</th>
                    <td>{{ $inventory->desc_state ?: '-' }}</td>
                </tr>

            </table>

            <hr>

            {{-- Deskripsi --}}
            <h5 class="mb-3">
                <i class="fas fa-align-left"></i>
                Deskripsi Barang
            </h5>

            <div class="p-3 bg-light rounded">
                {{ $inventory->description ?: 'Tidak ada deskripsi barang.' }}
            </div>

            <hr>

            {{-- Informasi Waktu --}}
            <h5 class="mb-3">
                <i class="fas fa-clock"></i>
                Informasi Pencatatan
            </h5>

            <table class="table table-bordered">

                <tr>
                    <th width="35%">Tanggal Ditambahkan</th>
                    <td>
                        {{ $inventory->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>
                        {{ $inventory->updated_at?->format('d-m-Y H:i') ?? '-' }}
                    </td>
                </tr>

            </table>

            {{-- Tombol Aksi --}}
            <div class="mt-4 text-right">

                <a href="{{ route('inventories.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <a href="{{ route('inventories.edit', $inventory->id) }}"
                   class="btn btn-warning">
                    <i class="fas fa-edit"></i>
                    Edit Barang
                </a>

            </div>

        </div>
    </div>

</div>

<style>
    .inventory-photo-wrapper {
        width: 100%;
        min-height: 250px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f8f9fa;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 15px;
    }

    .inventory-photo {
        width: 100%;
        max-height: 350px;
        object-fit: contain;
        border-radius: 6px;
    }

    .no-photo {
        text-align: center;
        color: #adb5bd;
    }

    .stock-card {
        padding: 18px;
        border-radius: 8px;
        border: 1px solid #e3e6f0;
        height: 100%;
    }

    .stock-card h6 {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 10px;
    }

    .stock-card h3 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .stock-card small {
        color: #6c757d;
    }

    .stock-total {
        background: #f0f3ff;
    }

    .stock-available,
    .stock-good {
        background: #eafaf1;
    }

    .stock-damaged {
        background: #fff8e6;
    }

    .stock-heavy {
        background: #fff0f0;
    }

    .stock-repair {
        background: #eaf5ff;
    }
</style>

@endsection
