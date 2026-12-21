
@extends('layouts.app')

@section('title', 'Data Inventaris')

@section('content')
<div class="section-header">
    <h1>Data Inventaris</h1>
</div>

<div class="section-body">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4>Daftar Barang Laboratorium</h4>
            <div class="card-header-action">
                <a href="{{ route('inventories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
            </div>
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('inventories.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama atau kode barang..."
                           value="{{ $search }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </div>
            </form>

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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventories as $item)
                            <tr>
                                <td>{{ $inventories->firstItem() + $loop->index }}</td>
                                <td>
                                    @if($item->photo)
                                        <img src="{{ asset('storage/'.$item->photo) }}"
                                            alt="{{ $item->name }}"
                                            class="inventory-thumbnail">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->code }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td>{{ $item->location->name ?? '-' }}</td>
                                <td>{{ $item->total_quantity }}</td>
                                <td>{{ $item->available_quantity }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($item->condition)) }}</td>
                                <td>
                                    <a href="{{ route('inventories.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('inventories.destroy', $item->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    Belum ada barang inventaris. Klik Tambah Barang untuk mulai mengisi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $inventories->links() }}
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
</style>
@endsection
