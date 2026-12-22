
@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<div class="section-header">
    <h1>Data Peminjaman</h1>
</div>

<div class="section-body">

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

            {{-- FILTER DATA --}}
            <form action="{{ route('loans.index') }}" method="GET" class="mb-4">
                <div class="row align-items-end">

                    {{-- Pencarian barang --}}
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
                                <option value="{{ $value }}"
                                    {{ request('status') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter khusus admin --}}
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
                            <select name="borrower_type" id="borrower_type" class="form-control">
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

                    {{-- Tombol filter --}}
                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Cari / Filter
                        </button>

                        <a href="{{ route('loans.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            {{-- EKSPOR KHUSUS ADMIN --}}
            @if(auth()->user()->hasRole('admin'))
                <div class="mb-4">
                    <a
                        href="{{ route('admin.loans.export.csv', request()->query()) }}"
                        class="btn btn-success"
                    >
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>

                    <a
                        href="{{ route('admin.loans.export.pdf', request()->query()) }}"
                        class="btn btn-danger"
                        target="_blank"
                    >
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            @endif

            {{-- TABEL PEMINJAMAN --}}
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

                                {{-- Nomor --}}
                                <td>
                                    {{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}
                                </td>

                                {{-- Informasi peminjam --}}
                                <td>
                                    <strong>
                                        {{ $loan->user->name ?? '-' }}
                                    </strong>

                                    @if(auth()->user()->hasRole('admin') && $loan->user)
                                        <br>

                                        <small class="text-muted">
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

                                            @if(method_exists($loan->user, 'getRoleNames'))
                                                <br>
                                                Jenis:
                                                {{ $loan->user->getRoleNames()->implode(', ') }}
                                            @endif
                                        </small>
                                    @endif
                                </td>

                                {{-- Barang --}}
                                <td>
                                    @forelse($loan->items as $item)
                                        <div class="mb-1">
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
                                            <a
                                                href="{{ route('loans.letter', $loan->id) }}"
                                                class="btn btn-outline-primary btn-sm"
                                            >
                                                <i class="fas fa-file-download"></i>
                                                Unduh Surat
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                {{-- Tanggal pinjam --}}
                                <td>
                                    {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}
                                </td>

                                {{-- Tanggal kembali --}}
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
                                            'partially_returned' => ['Dikembalikan Sebagian', 'warning'],
                                        ];

                                        [$statusLabel, $statusClass] =
                                            $statuses[$loan->status] ?? ['Tidak Diketahui', 'secondary'];
                                    @endphp

                                    <span class="badge badge-{{ $statusClass }}">
                                        {{ $statusLabel }}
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
                                    @if(auth()->user()->hasAnyRole(['mahasiswa', 'dosen']))
                                        <a
                                            href="{{ route('loans.show', $loan->id) }}"
                                            class="btn btn-info btn-sm"
                                        >
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @elseif(auth()->user()->hasRole('admin'))
                                        <a
                                            href="{{ route('loans.show', $loan->id) }}"
                                            class="btn btn-info btn-sm"
                                        >
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @endif
                                </td>

                                {{-- Aksi admin --}}
                                @if(auth()->user()->hasRole('admin'))
                                    <td>

                                        @if($loan->status === 'pending')

                                            {{-- Setujui --}}
                                            <form
                                                action="{{ route('loans.approve', $loan->id) }}"
                                                method="POST"
                                                class="d-inline"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-success btn-sm"
                                                    onclick="return confirm('Setujui peminjaman ini?')"
                                                >
                                                    <i class="fas fa-check"></i>
                                                    Setujui
                                                </button>
                                            </form>

                                            {{-- Tolak --}}
                                            <details class="mt-2">
                                                <summary
                                                    class="btn btn-danger btn-sm"
                                                    style="cursor: pointer; display: inline-block;"
                                                >
                                                    <i class="fas fa-times"></i>
                                                    Tolak
                                                </summary>

                                                <form
                                                    action="{{ route('loans.reject', $loan->id) }}"
                                                    method="POST"
                                                    class="mt-2"
                                                >
                                                    @csrf

                                                    <div class="form-group">
                                                        <label for="rejection_reason_{{ $loan->id }}">
                                                            Catatan Penolakan
                                                        </label>

                                                        <textarea
                                                            name="rejection_reason"
                                                            id="rejection_reason_{{ $loan->id }}"
                                                            class="form-control"
                                                            rows="3"
                                                            maxlength="2000"
                                                            placeholder="Tuliskan alasan penolakan untuk peminjam..."
                                                            required
                                                        ></textarea>
                                                    </div>

                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menolak peminjaman ini?')"
                                                    >
                                                        <i class="fas fa-paper-plane"></i>
                                                        Kirim Penolakan
                                                    </button>
                                                </form>
                                            </details>

                                        @elseif(in_array($loan->status, ['borrowed', 'partially_returned']))

                                            {{-- Pengembalian --}}
                                            <a
                                                href="{{ route('loans.return.form', $loan->id) }}"
                                                class="btn btn-primary btn-sm"
                                            >
                                                <i class="fas fa-undo"></i>
                                                Kembalikan
                                            </a>

                                        @else
                                            -
                                        @endif

                                    </td>
                                @endif

                            </tr>

                        @empty
                            <tr>
                                <td
                                    colspan="{{ auth()->user()->hasRole('admin') ? 8 : 7 }}"
                                    class="text-center"
                                >
                                    Belum ada data peminjaman.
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
