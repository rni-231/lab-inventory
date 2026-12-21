@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<div class="section-header">
    <h1>Data Peminjaman</h1>
</div>

<div class="section-body">

    {{-- Success notification --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error notification --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation errors --}}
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

        {{-- Card header --}}
        <div class="card-header">
            <h4>Daftar Peminjaman Inventaris</h4>

            @if(auth()->user()->hasAnyRole(['mahasiswa', 'dosen']))
                <div class="card-header-action">
                    <a href="{{ route('loans.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajukan Peminjaman
                    </a>
                </div>
            @endif
        </div>

        <div class="card-body">        
        {{-- Search and status filter --}}
        <form action="{{ route('loans.index') }}" method="GET" class="mb-4">
            <div class="row align-items-end">

                {{-- Search --}}
                <div class="col-md-4">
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

                {{-- Status --}}
                <div class="col-md-4">
                    <label for="status">Filter Status Peminjaman</label>

                    <select name="status" id="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                            Menunggu Persetujuan
                        </option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                            Disetujui
                        </option>
                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                            Sedang Dipinjam
                        </option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
                            Sudah Dikembalikan
                        </option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>
                            Terlambat
                        </option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari / Filter
                    </button>

                    <a href="{{ route('loans.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>

            </div>
        </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Barang Dipinjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Detail</th>

                            @if(auth()->user()->hasRole('admin'))
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($loans as $loan)

                            <tr>
                                {{-- Number --}}
                                <td>
                                    {{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}
                                </td>

                                {{-- Borrower --}}
                                <td>
                                    {{ $loan->user->name ?? '-' }}
                                </td>

                                {{-- Borrowed equipment and loan letter --}}
                                <td>
                                    @forelse($loan->items as $item)
                                        <div>
                                            {{ $item->inventory->name ?? 'Barang tidak ditemukan' }}

                                            <span class="text-muted">
                                                ({{ $item->quantity }} unit)
                                            </span>
                                        </div>
                                    @empty
                                        -
                                    @endforelse

                                    @if($loan->loan_letter_path)
                                        <div class="mt-2">
                                            <a href="{{ route('loans.letter', $loan->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-file-download"></i>
                                                Unduh Surat
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                {{-- Loan date --}}
                                <td>
                                    {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}
                                </td>

                                {{-- Expected return date --}}
                                <td>
                                    {{ $loan->return_date ? $loan->return_date->format('d-m-Y') : '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    @php
                                        $statuses = [
                                            'pending' => ['Menunggu Persetujuan', 'warning'],
                                            'approved' => ['Disetujui', 'info'],
                                            'borrowed' => ['Sedang Dipinjam', 'primary'],
                                            'rejected' => ['Ditolak', 'danger'],
                                            'returned' => ['Sudah Dikembalikan', 'success'],
                                            'overdue' => ['Terlambat', 'danger'],
                                        ];

                                        [$statusLabel, $statusClass] =
                                            $statuses[$loan->status] ?? ['Tidak Diketahui', 'secondary'];
                                    @endphp

                                    <span class="badge badge-{{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                {{-- Detail: visible to mahasiswa and dosen --}}
                                <td>
                                    @if(auth()->user()->hasAnyRole(['mahasiswa', 'dosen']))
                                        <a href="{{ route('loans.show', $loan->id) }}"
                                           class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                {{-- Admin actions --}}
                                @if(auth()->user()->hasRole('admin'))
                                    <td>

                                        @if($loan->status === 'pending')

                                            {{-- Approve --}}
                                            <form action="{{ route('loans.approve', $loan->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-success btn-sm"
                                                        onclick="return confirm('Setujui peminjaman ini?')">
                                                    Setujui
                                                </button>
                                            </form>

                                            {{-- Reject --}}
                                            <form action="{{ route('loans.reject', $loan->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Tolak peminjaman ini?')">
                                                    Tolak
                                                </button>
                                            </form>

                                        @elseif($loan->status === 'borrowed')

                                            {{-- Confirm return --}}
                                            <form action="{{ route('loans.return', $loan->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-primary btn-sm"
                                                        onclick="return confirm('Konfirmasi barang sudah dikembalikan?')">
                                                    Kembalikan
                                                </button>
                                            </form>

                                        @else
                                            -
                                        @endif

                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ auth()->user()->hasRole('admin') ? 8 : 7 }}"
                                    class="text-center">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $loans->links() }}
            </div>

        </div>
    </div>

</div>

@endsection