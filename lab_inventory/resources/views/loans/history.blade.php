
@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Riwayat Peminjaman</h4>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        @if (auth()->user()->hasRole('admin'))
                            <th>Peminjam</th>
                        @endif
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td>{{ $loans->firstItem() + $loop->index }}</td>

                            @if (auth()->user()->hasRole('admin'))
                                <td>{{ $loan->user->name ?? '-' }}</td>
                            @endif

                            <td>
                                @foreach ($loan->items as $item)
                                    {{ $item->inventory->name ?? 'Barang tidak tersedia' }}
                                    @if (!$loop->last)
                                        <br>
                                    @endif
                                @endforeach
                            </td>

                            <td>
                                @foreach ($loan->items as $item)
                                    {{ $item->quantity }}
                                    @if (!$loop->last)
                                        <br>
                                    @endif
                                @endforeach
                            </td>

                            <td>{{ $loan->loan_date?->format('d-m-Y') ?? '-' }}</td>
                            <td>{{ $loan->return_date?->format('d-m-Y') ?? '-' }}</td>

                            <td>
                                @php
                                    $statusLabels = [
                                        'pending' => 'Menunggu Persetujuan',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'borrowed' => 'Sedang Dipinjam',
                                        'returned' => 'Dikembalikan',
                                        'overdue' => 'Terlambat',
                                    ];

                                    $statusColors = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'borrowed' => 'primary',
                                        'returned' => 'success',
                                        'overdue' => 'danger',
                                    ];
                                @endphp

                                <span class="badge badge-{{ $statusColors[$loan->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$loan->status] ?? ucfirst($loan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('admin') ? 7 : 6 }}"
                                class="text-center">
                                Belum ada riwayat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection
