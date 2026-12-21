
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
        <form action="{{ route('loans.history') }}" method="GET" class="mb-4">
            <div class="row align-items-end">

                <div class="col-md-4 mb-3">
                    <label for="search">Cari Barang</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Nama atau kode barang..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4 mb-3">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach([
                            'pending' => 'Menunggu Persetujuan',
                            'approved' => 'Disetujui',
                            'borrowed' => 'Sedang Dipinjam',
                            'rejected' => 'Ditolak',
                            'partially_returned' => 'Dikembalikan Sebagian',
                            'returned' => 'Sudah Dikembalikan',
                            'overdue' => 'Terlambat',
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ request('status') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(auth()->user()->hasRole('admin'))
                    <div class="col-md-4 mb-3">
                        <label for="borrower">Cari Peminjam</label>
                        <input
                            type="text"
                            name="borrower"
                            id="borrower"
                            class="form-control"
                            placeholder="Nama, email, NIM/NIDN..."
                            value="{{ request('borrower') }}"
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="borrower_type">Jenis Peminjam</label>
                        <select name="borrower_type" id="borrower_type"
                                class="form-control">
                            <option value="">Semua Jenis</option>
                            <option value="mahasiswa"
                                {{ request('borrower_type') == 'mahasiswa' ? 'selected' : '' }}>
                                Mahasiswa
                            </option>
                            <option value="dosen"
                                {{ request('borrower_type') == 'dosen' ? 'selected' : '' }}>
                                Dosen
                            </option>
                        </select>
                    </div>
                @endif

                <div class="col-md-4 mb-3">
                    <label for="date_from">Tanggal Pinjam Dari</label>
                    <input type="date" name="date_from" id="date_from"
                        class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="date_to">Tanggal Pinjam Sampai</label>
                    <input type="date" name="date_to" id="date_to"
                        class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari / Filter
                    </button>

                    <a href="{{ route('loans.history') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>

            </div>
        </form>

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
                                        'partially_returned' => 'Dikembalikan Sebagian',
                                    ];

                                    $statusColors = [
                                        'pending' => 'warning',
                                        'partially_returned' => 'warning',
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
