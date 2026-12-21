@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Lokasi</h3>
            <p class="text-muted mb-0">Kelola lokasi penyimpanan inventaris.</p>
        </div>

        <a href="{{ route('locations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Lokasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Lokasi</th>
                        <th>Gedung</th>
                        <th>Lantai</th>
                        <th>Jumlah Inventaris</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($locations as $location)
                        <tr>
                            <td>{{ $locations->firstItem() + $loop->index }}</td>
                            <td>{{ $location->name }}</td>
                            <td>{{ $location->building ?? '-' }}</td>
                            <td>{{ $location->floor ?? '-' }}</td>
                            <td>{{ $location->inventories_count }}</td>
                            <td>
                                <a href="{{ route('locations.edit', $location->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('locations.destroy', $location->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data lokasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $locations->links() }}
        </div>
    </div>
</div>
@endsection