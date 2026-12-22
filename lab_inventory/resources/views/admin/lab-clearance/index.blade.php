
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Surat Keterangan Bebas Laboratorium</h3>
            <p class="text-muted mb-0">
                Kelola penerbitan surat bebas laboratorium untuk mahasiswa.
            </p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Daftar Mahasiswa --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Penerbitan Surat</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.lab-clearance.index') }}"
                  method="GET"
                  class="mb-3">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama atau NIM mahasiswa..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Cari
                        </button>

                        <a href="{{ route('admin.lab-clearance.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Mahasiswa</th>
                            <th width="180">NIM</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>
                                    {{ $students->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $student->name }}</td>

                                <td>{{ $student->nim ?? '-' }}</td>

                                <td>
                                    @if($student->nim)
                                        <form action="{{ route('admin.lab-clearance.store', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Terbitkan surat bebas laboratorium untuk {{ addslashes($student->name) }}?')">
                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-sm btn-success">
                                                <i class="fas fa-file-signature"></i>
                                                Terbitkan Surat
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                class="btn btn-sm btn-secondary"
                                                disabled>
                                            NIM Belum Ada
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Tidak ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $students->links() }}
        </div>
    </div>

    {{-- Riwayat Surat --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Surat Bebas Laboratorium</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nomor Surat</th>
                            <th>Nama Mahasiswa</th>
                            <th width="150">NIM</th>
                            <th width="140">Tanggal Terbit</th>
                            <th width="160">Diterbitkan Oleh</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($certificates as $certificate)
                            <tr>
                                <td>
                                    {{ $certificates->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $certificate->certificate_number }}
                                </td>

                                <td>{{ $certificate->student_name }}</td>

                                <td>{{ $certificate->student_nim }}</td>

                                <td>
                                    {{ $certificate->issued_at?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $certificate->issuer?->name ?? '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.lab-clearance.download', $certificate->id) }}"
                                       class="btn btn-sm btn-primary"
                                       target="_blank">
                                        <i class="fas fa-file-pdf"></i>
                                        PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada surat yang diterbitkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $certificates->links() }}
        </div>
    </div>
</div>
@endsection
