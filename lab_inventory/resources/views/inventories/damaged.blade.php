
@extends('layouts.app')

@section('title', 'Daftar Barang Rusak')

@section('content')
<div class="section-header">
    <h1>Daftar Barang Rusak</h1>
</div>

<div class="section-body">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4>Inventaris yang Membutuhkan Perbaikan</h4>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Rusak Ringan</th>
                        <th>Rusak Berat</th>
                        <th>Dalam Perbaikan</th>
                        <th>Total Rusak</th>
                        <th>Perbaikan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($inventories as $inventory)

                        @php
                            $damagedQuantity =
                                $inventory->light_damage_quantity
                                + $inventory->heavy_damage_quantity
                                + $inventory->repair_quantity;
                        @endphp

                        <tr>
                            <td>{{ $inventories->firstItem() + $loop->index }}</td>

                            <td>{{ $inventory->code }}</td>

                            <td>{{ $inventory->name }}</td>

                            <td>{{ $inventory->category->name ?? '-' }}</td>

                            <td>{{ $inventory->location->name ?? '-' }}</td>

                            <td>
                                <span class="badge badge-warning">
                                    {{ $inventory->light_damage_quantity }} unit
                                </span>
                            </td>

                            <td>
                                <span class="badge badge-danger">
                                    {{ $inventory->heavy_damage_quantity }} unit
                                </span>
                            </td>

                            <td>
                                <span class="badge badge-info">
                                    {{ $inventory->repair_quantity }} unit
                                </span>
                            </td>

                            <td>
                                <strong>{{ $damagedQuantity }} unit</strong>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.inventories.repair', $inventory->id) }}"
                                    method="POST"
                                    class="d-flex align-items-center"
                                    style="gap: 8px;"
                                >
                                    @csrf

                                    <input
                                        type="number"
                                        name="quantity"
                                        class="form-control"
                                        min="1"
                                        max="{{ $damagedQuantity }}"
                                        placeholder="Jumlah"
                                        required
                                        style="width: 100px;"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('Tandai barang ini sebagai sudah diperbaiki?')"
                                    >
                                        <i class="fas fa-tools"></i>
                                        Perbaiki
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">
                                Tidak ada barang rusak saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $inventories->links() }}
            </div>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Dashboard
    </a>

</div>
@endsection
