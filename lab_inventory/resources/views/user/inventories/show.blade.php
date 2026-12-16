@extends('layouts.app')

@section('title', 'Detail Inventaris')

@section('page-title', 'Detail Inventaris')

@section('content')

<div class="row">

    {{-- Inventory Information --}}
    <div class="col-md-8">
        <div class="card">

            <div class="card-header">
                <h4>{{ $inventory->name }}</h4>

                <div class="card-header-action">
                    <a href="{{ route('user.inventories.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">

                {{-- Inventory Photo --}}
                @if ($inventory->photo)
                    <div class="text-center mb-4">
                        <img
                            src="{{ asset('storage/' . $inventory->photo) }}"
                            alt="{{ $inventory->name }}"
                            class="img-fluid rounded"
                            style="max-height: 350px; object-fit: contain;"
                        >
                    </div>
                @else
                    <div class="text-center bg-light rounded py-5 mb-4">
                        <i class="fas fa-box-open fa-4x text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            Foto inventaris belum tersedia.
                        </p>
                    </div>
                @endif

                {{-- Description --}}
                <h6 class="font-weight-bold">Deskripsi</h6>

                <p>
                    {{ $inventory->description ?? 'Belum ada deskripsi.' }}
                </p>

                <hr>

                {{-- Inventory Details --}}
                <h6 class="font-weight-bold mb-3">
                    Informasi Inventaris
                </h6>

                <div class="table-responsive">
                    <table class="table table-bordered">

                        <tr>
                            <th width="35%">Kode Inventaris</th>
                            <td>{{ $inventory->code }}</td>
                        </tr>

                        <tr>
                            <th>Nama Alat</th>
                            <td>{{ $inventory->name }}</td>
                        </tr>

                        <tr>
                            <th>Kategori</th>
                            <td>{{ $inventory->category->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $inventory->location->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Gedung</th>
                            <td>{{ $inventory->location->building ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Lantai</th>
                            <td>{{ $inventory->location->floor ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Kondisi</th>
                            <td>
                                @if ($inventory->condition === 'baik')
                                    <span class="badge badge-success">Baik</span>
                                @elseif ($inventory->condition === 'rusak_ringan')
                                    <span class="badge badge-warning">Rusak Ringan</span>
                                @else
                                    <span class="badge badge-danger">Rusak Berat</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Keterangan Kondisi</th>
                            <td>{{ $inventory->desc_state ?? '-' }}</td>
                        </tr>

                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- Availability Information --}}
    <div class="col-md-4">

        <div class="card card-primary">
            <div class="card-header">
                <h4>Ketersediaan</h4>
            </div>

            <div class="card-body">

                <div class="mb-4">
                    <p class="text-muted mb-1">Jumlah Total</p>
                    <h3>{{ $inventory->total_quantity }}</h3>
                </div>

                <div class="mb-4">
                    <p class="text-muted mb-1">Jumlah Tersedia</p>
                    <h3>{{ $inventory->available_quantity }}</h3>
                </div>

                <hr>

                <p class="text-muted mb-2">Status Ketersediaan</p>

                @if ($inventory->available_quantity > 0)
                    <span class="badge badge-success">
                        Tersedia
                    </span>
                @else
                    <span class="badge badge-danger">
                        Sedang Tidak Tersedia
                    </span>
                @endif

            </div>
        </div>

    </div>

</div>

@endsection
