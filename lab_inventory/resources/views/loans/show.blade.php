
@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="section-header">
    <h1>Detail Peminjaman</h1>
</div>

<div class="section-body">

    @php
        $borrowerName = $loan->borrower_name
            ?: ($loan->user?->name ?? '-');

        $identity = $loan->borrower_identity;

        if (!$identity && $loan->user) {
            foreach ([
                'nim',
                'nip',
                'nidn',
                'identity_number',
                'employee_number',
                'student_number',
            ] as $field) {
                if (!empty($loan->user->{$field})) {
                    $identity = $loan->user->{$field};
                    break;
                }
            }
        }

        $borrowerType = $loan->borrower_type;

        if (!$borrowerType && $loan->user && method_exists($loan->user, 'getRoleNames')) {
            $borrowerType = $loan->user->getRoleNames()->implode(', ');
        }

        $statuses = [
            'pending' => ['Menunggu Persetujuan', 'warning'],
            'approved' => ['Disetujui', 'info'],
            'borrowed' => ['Sedang Dipinjam', 'primary'],
            'rejected' => ['Ditolak', 'danger'],
            'returned' => ['Sudah Dikembalikan', 'success'],
            'overdue' => ['Terlambat', 'danger'],
            'partially_returned' => ['Dikembalikan Sebagian', 'warning'],
        ];

        [$statusLabel, $statusColor] =
            $statuses[$loan->status] ?? ['Tidak Diketahui', 'secondary'];
    @endphp

    <div class="card">

        <div class="card-header">
            <h4>Informasi Pengajuan #{{ $loan->id }}</h4>

            <div class="card-header-action">
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body">

            {{-- STATUS --}}
            <div class="mb-4">
                <h6>Status Peminjaman</h6>

                <span class="badge badge-{{ $statusColor }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <h6>Informasi Peminjam</h6>

            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nama Peminjam</th>
                    <td>{{ $borrowerName }}</td>
                </tr>

                <tr>
                    <th>Jenis Peminjam</th>
                    <td>{{ $borrowerType ?: '-' }}</td>
                </tr>

                <tr>
                    <th>Nomor Identitas</th>
                    <td>{{ $identity ?: '-' }}</td>
                </tr>

                <tr>
                    <th>Kontak</th>
                    <td>{{ $loan->borrower_contact ?: '-' }}</td>
                </tr>
            </table>

            <hr>

            <h6>Informasi Peminjaman</h6>

            <table class="table table-bordered">
                <tr>
                    <th width="30%">Tanggal Peminjaman</th>
                    <td>{{ $loan->loan_date?->format('d-m-Y') ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Rencana Pengembalian</th>
                    <td>{{ $loan->return_date?->format('d-m-Y') ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Tanggal Pengembalian Aktual</th>
                    <td>{{ $loan->actual_return_date?->format('d-m-Y') ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Tujuan Peminjaman</th>
                    <td>{{ $loan->purpose ?: '-' }}</td>
                </tr>

                <tr>
                    <th>Catatan</th>
                    <td>{{ $loan->notes ?: '-' }}</td>
                </tr>

                <tr>
                    <th>Diproses Oleh</th>
                    <td>{{ $loan->approver?->name ?? 'Belum diproses' }}</td>
                </tr>
            </table>

            @if($loan->loan_letter_path)
                <div class="mb-3">
                    <a
                        href="{{ route('loans.letter', $loan->id) }}"
                        class="btn btn-outline-primary"
                    >
                        <i class="fas fa-file-download"></i>
                        Unduh Surat Peminjaman
                    </a>
                </div>
            @endif

            <hr>

            <h6>Daftar Barang yang Dipinjam</h6>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Inventaris</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Kondisi Saat Dipinjam</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($loan->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->inventory->code ?? '-' }}</td>
                                <td>{{ $item->inventory->name ?? 'Barang tidak ditemukan' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->condition_before ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada barang dalam pengajuan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
