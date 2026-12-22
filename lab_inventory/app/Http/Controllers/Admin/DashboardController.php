
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<div class="row">

    {{-- TOTAL KATEGORI --}}
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <a href="{{ route('categories.index') }}" class="text-decoration-none">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Kategori</h4></div>
                    <div class="card-body">{{ $stats['categories'] ?? 0 }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- TOTAL LOKASI --}}
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <a href="{{ route('locations.index') }}" class="text-decoration-none">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Lokasi</h4></div>
                    <div class="card-body">{{ $stats['locations'] ?? 0 }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- TOTAL INVENTARIS --}}
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <a href="{{ route('inventories.index') }}" class="text-decoration-none">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Inventaris</h4></div>
                    <div class="card-body">{{ $stats['inventories'] ?? 0 }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- TOTAL STOK --}}
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <a href="{{ route('inventories.index') }}" class="text-decoration-none">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-cubes"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Stok</h4></div>
                    <div class="card-body">{{ $stats['stock'] ?? 0 }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- MENUNGGU PERSETUJUAN --}}
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <a href="{{ route('loans.index') }}" class="text-decoration-none">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Menunggu</h4></div>
                    <div class="card-body">{{ $stats['pending'] ?? 0 }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- TOTAL PENGGUNA --}}
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <a href="{{ route('users.index') }}" class="text-decoration-none">
            <div class="card card-statistic-1">
                <div class="card-icon bg-secondary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Pengguna</h4></div>
                    <div class="card-body">{{ $stats['users'] ?? 0 }}</div>
                </div>
            </div>
        </a>
    </div>

</div>

{{-- RINGKASAN STOK DAN PEMINJAMAN --}}
<div class="row">

    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-boxes mr-2"></i> Ringkasan Stok</h4>
            </div>
            <div class="card-body">
                <h2>{{ $stats['stock'] ?? 0 }} Unit</h2>
                <p class="text-muted">Total seluruh stok barang</p>

                <hr>

                <h5 class="text-success">
                    <i class="fas fa-check-circle"></i>
                    {{ $stats['available'] ?? 0 }} Unit Tersedia
                </h5>

                <p class="text-muted mb-0">
                    Barang yang masih dapat dipinjam.
                </p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-exchange-alt mr-2"></i> Ringkasan Peminjaman</h4>
            </div>
            <div class="card-body">
                <p>
                    Menunggu Persetujuan:
                    <strong class="text-warning">{{ $stats['pending'] ?? 0 }}</strong>
                </p>
                <p>
                    Disetujui / Sedang Dipinjam:
                    <strong class="text-primary">{{ $stats['approved'] ?? 0 }}</strong>
                </p>
                <p>
                    Ditolak:
                    <strong class="text-danger">{{ $stats['rejected'] ?? 0 }}</strong>
                </p>
                <p class="mb-0">
                    Dikembalikan:
                    <strong class="text-success">{{ $stats['returned'] ?? 0 }}</strong>
                </p>
            </div>
        </div>
    </div>

</div>

{{-- PEMINJAMAN TERBARU --}}
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h4><i class="fas fa-history mr-2"></i> Peminjaman Terbaru</h4>

                <div class="card-header-action">
                    <a href="{{ route('loans.index') }}" class="btn btn-primary btn-sm">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Peminjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($recentLoans as $loan)
                                <tr>
                                    <td>#{{ $loan->id }}</td>

                                    <td>
                                        {{ $loan->borrower_name ?: ($loan->user?->name ?? '-') }}
                                    </td>

                                    <td>
                                        {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}
                                    </td>

                                    <td>
                                        {{ $loan->return_date ? $loan->return_date->format('d-m-Y') : '-' }}
                                    </td>

                                    <td>
                                        @php
                                            $statusClass = [
                                                'pending' => 'warning',
                                                'approved' => 'info',
                                                'borrowed' => 'primary',
                                                'rejected' => 'danger',
                                                'returned' => 'success',
                                                'overdue' => 'danger',
                                            ][$loan->status] ?? 'secondary';
                                        @endphp

                                        <span class="badge badge-{{ $statusClass }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="mb-0">Belum ada data peminjaman.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
