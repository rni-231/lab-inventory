@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="section-header">
    <h1>Ajukan Peminjaman</h1>
</div>

<div class="section-body">

    <div class="card">
        <div class="card-header">
            <h4>Formulir Peminjaman Inventaris</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('loans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Tanggal Peminjaman</label>
                    <input type="date"
                           name="loan_date"
                           class="form-control"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('loan_date') }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Tanggal Pengembalian</label>
                    <input type="date"
                           name="return_date"
                           class="form-control"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('return_date') }}"
                           required>
                </div>

                <hr>

                <h6>Barang yang Dipinjam</h6>

                <div id="item-container">
                    <div class="item-row border rounded p-3 mb-3">

                        <div class="form-group">
                            <label>Pilih Inventaris</label>
                            <select name="items[0][inventory_id]"
                                    class="form-control"
                                    required>
                                <option value="">-- Pilih Barang --</option>

                                @foreach($inventories as $inventory)
                                    <option value="{{ $inventory->id }}">
                                        {{ $inventory->name }}
                                        (Stok tersedia: {{ $inventory->available_quantity }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-0">
                            <label>Jumlah Barang</label>
                            <input type="number"
                                   name="items[0][quantity]"
                                   class="form-control"
                                   min="1"
                                   value="1"
                                   required>
                        </div>

                    </div>
                </div>

                <button type="button"
                        class="btn btn-info btn-sm mb-4"
                        onclick="addItem()">
                    <i class="fas fa-plus"></i> Tambah Barang
                </button>

                <hr>
                <div class="form-group">
                    <label>Surat Peminjaman Inventaris</label>

                    <div class="alert alert-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-alt fa-2x mr-3"></i>

                            <div>
                                <strong>Template Surat Peminjaman</strong>
                                <p class="mb-2">
                                    Silakan buka template surat peminjaman
                                    dan lengkapi dokumen sebelum mengirim pengajuan.
                                </p>

                                <a href="#"
                                target="_blank"
                                class="btn btn-primary btn-sm"
                                onclick="alert('Template surat belum tersedia. Silakan hubungi admin.'); return false;">
                                    <i class="fas fa-external-link-alt"></i>
                                    Buka Surat Peminjaman
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="form-group">
                    <label for="loan_letter">Upload Surat Peminjaman *</label>

                    <input type="file"
                        name="loan_letter"
                        id="loan_letter"
                        class="form-control"
                        accept=".pdf,.doc,.docx"
                        required>

                    <small class="form-text text-muted">
                        Format yang diperbolehkan: PDF, DOC, DOCX.
                        Ukuran maksimal 5 MB.
                    </small>
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan keperluan peminjaman...">{{ old('notes') }}</textarea>
                </div>

                <div class="text-right">
                    <a href="{{ route('loans.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Pengajuan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    let itemIndex = 1;

    function addItem() {
        const container = document.getElementById('item-container');

        const row = document.createElement('div');
        row.className = 'item-row border rounded p-3 mb-3';

        row.innerHTML = `
            <div class="d-flex justify-content-between mb-2">
                <strong>Barang Tambahan</strong>
                <button type="button"
                        class="btn btn-danger btn-sm"
                        onclick="this.closest('.item-row').remove()">
                    Hapus
                </button>
            </div>

            <div class="form-group">
                <label>Pilih Inventaris</label>
                <select name="items[${itemIndex}][inventory_id]"
                        class="form-control"
                        required>
                    <option value="">-- Pilih Barang --</option>

                    @foreach($inventories as $inventory)
                        <option value="{{ $inventory->id }}">
                            {{ addslashes($inventory->name) }}
                            (Stok tersedia: {{ $inventory->available_quantity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-0">
                <label>Jumlah Barang</label>
                <input type="number"
                       name="items[${itemIndex}][quantity]"
                       class="form-control"
                       min="1"
                       value="1"
                       required>
            </div>
        `;

        container.appendChild(row);
        itemIndex++;
    }
</script>
@endsection
