@extends('layouts.app')

@section('title', 'Riwayat Perbaikan')

@section('content')
<div class="section-header">
    <h1>Riwayat Perbaikan Barang</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Perbaikan</h4>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Inventaris</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Diperbaiki</th>
                        <th>Diperbaiki Oleh</th>
                        <th>Tanggal Perbaikan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($repairs as $repair)
                        <tr>
                            <td>{{ $repairs->firstItem() + $loop->index }}</td>
                            <td>{{ $repair->inventory->code ?? '-' }}</td>
                            <td>{{ $repair->inventory->name ?? 'Inventaris dihapus' }}</td>
                            <td>{{ $repair->quantity }} unit</td>
                            <td>{{ $repair->repairedBy->name ?? 'Pengguna dihapus' }}</td>
                            <td>{{ $repair->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada riwayat perbaikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $repairs->links() }}
        </div>
    </div>

    <a href="{{ route('admin.inventories.damaged') }}"
       class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Daftar Barang Rusak
    </a>
</div>
@endsection
