
@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="section-header">
    <h1>Data Peminjaman</h1>
</div>

<div class="section-body">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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

                            @if(auth()->user()->hasRole('admin'))
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td>{{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}</td>

                                <td>
                                    {{ $loan->user->name ?? '-' }}
                                </td>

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

                                @if(auth()->user()->hasRole('admin'))
                                    <td>
                                        @if($loan->status === 'pending')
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
                                <td colspan="{{ auth()->user()->hasRole('admin') ? 7 : 6 }}"
                                    class="text-center">
                                    Belum ada data peminjaman.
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
</div>
@endsection
