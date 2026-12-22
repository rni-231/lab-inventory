
@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')

<div class="section-header">
    <h1>Riwayat Peminjaman</h1>
</div>

<div class="section-body">

    <div class="card">

        <div class="card-header">
            <h4>Riwayat Peminjaman Inventaris</h4>
        </div>

        <div class="card-body">

            {{-- Notifikasi --}}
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

            {{-- FILTER RIWAYAT --}}
            <form action="{{ route('loans.history') }}" method="GET" class="mb-4">

                <div class="row align-items-end">

                    {{-- Cari barang --}}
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

                    {{-- Status --}}
                    <div class="col-md-4 mb-3">
                        <label for="status">Status Peminjaman</label>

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

                                <option
                                    value="{{ $value }}"
                                    {{ request('status') == $value ? 'selected' : '' }}
                                >
                                    {{ $label }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    {{-- Filter admin --}}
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

                            <select
                                name="borrower_type"
                                id="borrower_type"
                                class="form-control"
                            >
                                <option value="">Semua Jenis</option>

                                <option
                                    value="mahasiswa"
                                    {{ request('borrower_type') == 'mahasiswa' ? 'selected' : '' }}
                                >
                                    Mahasiswa
                                </option>

                                <option
                                    value="dosen"
                                    {{ request('borrower_type') == 'dosen' ? 'selected' : '' }}
                                >
                                    Dosen
                                </option>
                            </select>
                        </div>

                    @endif

                    {{-- Tanggal mulai --}}
                    <div class="col-md-4 mb-3">
                        <label for="date_from">Tanggal Pinjam Dari</label>

                        <input
                            type="date"
                            name="date_from"
                            id="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}"
                        >
                    </div>

                    {{-- Tanggal akhir --}}
                    <div class="col-md-4 mb-3">
                        <label for="date_to">Tanggal Pinjam Sampai</label>

                        <input
                            type="date"
                            name="date_to"
                            id="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}"
                        >
                    </div>

                    {{-- Tombol --}}
                    <div class="col-md-4 mb-3">

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Cari / Filter
                        </button>

                        <a href="{{ route('loans.history') }}" class="btn btn-light">
                            Reset
                        </a>

                    </div>

                </div>
            </form>

            {{-- EXPORT KHUSUS ADMIN --}}
            @if(auth()->user()->hasRole('admin'))

                <div class="mb-4">

                    <a
                        href="{{ route('admin.loans.export.csv', request()->query()) }}"
                        class="btn btn-success"
                    >
                        <i class="fas fa-file-csv"></i>
                        Export CSV
                    </a>

                    <a
                        href="{{ route('admin.loans.export.pdf', request()->query()) }}"
                        class="btn btn-danger"
                        target="_blank"
                    >
                        <i class="fas fa-file-pdf"></i>
                        Export PDF
                    </a>

                </div>

            @endif

            {{-- TABEL RIWAYAT --}}
            <div class="table-responsive">

                <table class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>No.</th>

                            @if(auth()->user()->hasRole('admin'))
                                <th>Peminjam</th>
                            @endif

                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($loans as $loan)

                            <tr>

                                {{-- Nomor --}}
                                <td>
                                    {{ $loans->firstItem() + $loop->index }}
                                </td>

                                {{-- Peminjam khusus admin --}}
                                @if(auth()->user()->hasRole('admin'))

                                    <td>
                                        <strong>
                                            {{ $loan->borrower_name ?: ($loan->user?->name ?? '-') }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            {{-- Identitas peminjam tamu --}}
                                            @if($loan->borrower_identity)

                                                Identitas:
                                                {{ $loan->borrower_identity }}

                                            {{-- Identitas peminjam terdaftar --}}
                                            @elseif($loan->user)

                                                @php
                                                    $identityFields = [
                                                        'nim' => 'NIM',
                                                        'nip' => 'NIP',
                                                        'nidn' => 'NIDN',
                                                        'identity_number' => 'Nomor Identitas',
                                                        'employee_number' => 'Nomor Pegawai',
                                                        'student_number' => 'Nomor Mahasiswa',
                                                    ];

                                                    $identityFound = false;
                                                @endphp

                                                @foreach($identityFields as $field => $label)

                                                    @if(!empty($loan->user->{$field}))

                                                        {{ $label }}:
                                                        {{ $loan->user->{$field} }}

                                                        @php
                                                            $identityFound = true;
                                                        @endphp

                                                        @break

                                                    @endif

                                                @endforeach

                                                @if(!$identityFound)
                                                    Identitas belum tersedia
                                                @endif

                                            @else

                                                Identitas belum tersedia

                                            @endif

                                            <br>

                                            Jenis:
                                            {{ $loan->borrower_type ?: ($loan->user ? $loan->user->getRoleNames()->implode(', ') : 'Tamu') }}

                                        </small>
                                    </td>

                                @endif

                                {{-- Barang --}}
                                <td>
                                    @forelse($loan->items as $item)

                                        <div class="mb-1">
                                            {{ $item->inventory->name ?? 'Barang tidak tersedia' }}
                                        </div>

                                    @empty
                                        -
                                    @endforelse
                                </td>

                                {{-- Jumlah --}}
                                <td>
                                    @forelse($loan->items as $item)

                                        <div class="mb-1">
                                            {{ $item->quantity }} unit
                                        </div>

                                    @empty
                                        -
                                    @endforelse
                                </td>

                                {{-- Tanggal pinjam --}}
                                <td>
                                    {{ $loan->loan_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                {{-- Tanggal kembali --}}
                                <td>
                                    {{ $loan->return_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td>

                                    @php
                                        $statusLabels = [
                                            'pending' => 'Menunggu Persetujuan',
                                            'partially_returned' => 'Dikembalikan Sebagian',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            'borrowed' => 'Sedang Dipinjam',
                                            'returned' => 'Dikembalikan',
                                            'overdue' => 'Terlambat',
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

                                    @if($loan->status === 'rejected' && !empty($loan->notes))
                                        <div class="mt-2">
                                            <small class="text-danger">
                                                <strong>Alasan:</strong>
                                                {{ $loan->notes }}
                                            </small>
                                        </div>
                                    @endif

                                </td>

                                {{-- Detail --}}
                                <td>
                                    <a
                                        href="{{ route('loans.show', $loan->id) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="{{ auth()->user()->hasRole('admin') ? 8 : 7 }}"
                                    class="text-center"
                                >
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $loans->appends(request()->query())->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
