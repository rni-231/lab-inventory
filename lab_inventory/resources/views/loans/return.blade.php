
@extends('layouts.app')

@section('title', 'Form Pengembalian Barang')

@section('content')

<div class="section-header">
    <h1>Pengembalian Barang</h1>
</div>

<div class="section-body">

    <div class="card">
        <div class="card-header">
            <h4>Form Pengembalian Peminjaman #{{ $loan->id }}</h4>
        </div>

        <div class="card-body">

            <div class="mb-4">
                <p>
                    <strong>Peminjam:</strong>
                    {{ $loan->borrower_name ?: ($loan->user?->name ?? '-') }}
                </p>

                <p>
                    <strong>Tanggal Pinjam:</strong>
                    {{ $loan->loan_date?->format('d-m-Y') ?? '-' }}
                </p>

                <p>
                    <strong>Tanggal Rencana Kembali:</strong>
                    {{ $loan->return_date?->format('d-m-Y') ?? '-' }}
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                @csrf

                <div class="table-responsive">

                    <button type="button"
                            class="btn btn-info btn-sm mb-3"
                            onclick="returnAllRemaining()">
                        <i class="fas fa-check-double"></i>
                        Kembalikan Semua Sisa Barang
                    </button>

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Dipinjam</th>
                                <th>Sudah Kembali</th>
                                <th>Sisa</th>
                                <th>Jumlah Dikembalikan Sekarang</th>
                                <th>Kondisi</th>
                                <th>Catatan Kerusakan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($loan->items as $index => $item)

                                @php
                                    $remaining = $item->quantity - $item->returned_quantity;
                                @endphp

                                <tr>
                                    <td>
                                        {{ $item->inventory->name ?? 'Barang tidak ditemukan' }}

                                        {{-- ID item peminjaman yang dibutuhkan controller --}}
                                        <input
                                            type="hidden"
                                            name="items[{{ $index }}][loan_item_id]"
                                            value="{{ $item->id }}"
                                        >
                                    </td>

                                    <td>{{ $item->quantity }}</td>

                                    <td>{{ $item->returned_quantity }}</td>

                                    <td>
                                        <strong>{{ $remaining }}</strong>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][quantity]"
                                            class="form-control return-quantity"
                                            min="0"
                                            max="{{ $remaining }}"
                                            value="{{ old('items.'.$index.'.quantity', 0) }}"
                                            required
                                            {{ $remaining <= 0 ? 'disabled' : '' }}
                                        >
                                    </td>

                                    <td>
                                        <select
                                            name="items[{{ $index }}][condition]"
                                            class="form-control return-condition"
                                            {{ $remaining <= 0 ? 'disabled' : '' }}
                                        >
                                            <option value="">Pilih kondisi</option>

                                            <option value="baik"
                                                @selected(old('items.'.$index.'.condition') === 'baik')>
                                                Baik
                                            </option>

                                            <option value="rusak_ringan"
                                                @selected(old('items.'.$index.'.condition') === 'rusak_ringan')>
                                                Rusak Ringan
                                            </option>

                                            <option value="rusak_berat"
                                                @selected(old('items.'.$index.'.condition') === 'rusak_berat')>
                                                Rusak Berat
                                            </option>
                                        </select>
                                    </td>

                                    <td>
                                        <textarea
                                            name="items[{{ $index }}][damage_notes]"
                                            class="form-control"
                                            rows="2"
                                            placeholder="Catatan jika rusak..."
                                            {{ $remaining <= 0 ? 'disabled' : '' }}
                                        >{{ old('items.'.$index.'.damage_notes') }}</textarea>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Tidak ada barang dalam peminjaman ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="form-group mt-4">
                    <label for="notes">Catatan Pengembalian</label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Catatan tambahan (opsional)"
                    >{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="btn btn-primary"
                        onclick="return confirm('Simpan data pengembalian barang ini?')">
                    <i class="fas fa-check"></i>
                    Simpan Pengembalian
                </button>

                <a href="{{ route('loans.index') }}" class="btn btn-light">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

<script>
    function returnAllRemaining() {
        document.querySelectorAll('.return-quantity').forEach(function(input) {
            if (!input.disabled) {
                input.value = input.max;

                const row = input.closest('tr');
                const condition = row.querySelector('.return-condition');

                if (condition && !condition.value) {
                    condition.value = 'baik';
                }
            }
        });
    }
</script>

@endsection
