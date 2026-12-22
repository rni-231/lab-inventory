
@extends('layouts.app')

@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard Super Admin')

@section('content')

@php
    $cards = [
        ['label' => 'Kategori', 'value' => $stats['categories'] ?? 0, 'icon' => 'fas fa-tags', 'color' => 'primary', 'route' => 'categories.index'],
        ['label' => 'Lokasi', 'value' => $stats['locations'] ?? 0, 'icon' => 'fas fa-map-marker-alt', 'color' => 'info', 'route' => 'locations.index'],
        ['label' => 'Inventaris', 'value' => $stats['inventories'] ?? 0, 'icon' => 'fas fa-boxes', 'color' => 'success', 'route' => 'inventories.index'],
        ['label' => 'Total Stok', 'value' => $stats['stock'] ?? 0, 'icon' => 'fas fa-cubes', 'color' => 'warning', 'route' => 'inventories.index'],
        ['label' => 'Menunggu Persetujuan', 'value' => $stats['pending'] ?? 0, 'icon' => 'fas fa-clock', 'color' => 'danger', 'route' => 'admin.dashboard'],
        ['label' => 'Pengguna', 'value' => $stats['users'] ?? 0, 'icon' => 'fas fa-users', 'color' => 'secondary', 'route' => 'users.index'],
    ];
@endphp

<div class="section-header">
    <h1>Dashboard Super Admin</h1>
</div>

<div class="row">
    @foreach ($cards as $card)
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <a href="{{ route($card['route']) }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-{{ $card['color'] }}">
                        <i class="{{ $card['icon'] }}"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>{{ $card['label'] }}</h4>
                        </div>
                        <div class="card-body">
                            {{ $card['value'] }}
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Ringkasan Stok</h4>
            </div>
            <div class="card-body">
                <h3>{{ $stats['stock'] ?? 0 }}</h3>
                <p class="text-muted">Total seluruh stok barang</p>

                <h5 class="text-success">
                    {{ $stats['available'] ?? 0 }} unit tersedia
                </h5>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Ringkasan Peminjaman</h4>
            </div>
            <div class="card-body">
                <p>Menunggu: <strong>{{ $stats['pending'] ?? 0 }}</strong></p>
                <p>Disetujui: <strong>{{ $stats['approved'] ?? 0 }}</strong></p>
                <p>Ditolak: <strong>{{ $stats['rejected'] ?? 0 }}</strong></p>
                <p>Dikembalikan: <strong>{{ $stats['returned'] ?? 0 }}</strong></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Peminjaman Terbaru</h4>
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
                                    <td>{{ $loan->id }}</td>
                                    <td>
                                        {{ $loan->borrower_name ?? $loan->user_name ?? '-' }}
                                    </td>
                                    <td>{{ $loan->loan_date ?? '-' }}</td>
                                    <td>{{ $loan->return_date ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        Belum ada data peminjaman.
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
