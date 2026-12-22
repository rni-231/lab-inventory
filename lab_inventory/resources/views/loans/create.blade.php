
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

            <form action="{{ route('loans.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- IDENTITAS PEMINJAM --}}
                <h6 class="mb-3">
                    <i class="fas fa-user mr-1"></i>
                    Identitas Peminjam
                </h6>

                <div class="border rounded p-3 mb-4">

                    @auth
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Nama Lengkap</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $borrower->name ?? auth()->user()->name }}"
                                       readonly>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Nomor Induk (NIM/NIP/NIDN)</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $identity ?? '' }}"
                                       readonly>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email"
                                       class="form-control"
                                       value="{{ $borrower->email ?? auth()->user()->email }}"
                                       readonly>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Nomor Telepon</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $borrower->phone ?? '-' }}"
                                       readonly>
                            </div>
                        </div>

                        <small class="text-muted">
                            Identitas peminjam diambil otomatis dari akun yang sedang login.
                        </small>
                    @else
                        <div class="alert alert-info">
                            Silakan isi identitas dengan benar. Pengajuan dapat dilakukan
                            tanpa membuat akun.
                        </div>

                        <div class="form-group">
                            <label for="borrower_type">Jenis Peminjam *</label>
                            <select name="borrower_type"
                                    id="borrower_type"
                                    class="form-control @error('borrower_type') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Jenis Peminjam --</option>
                                <option value="mahasiswa" {{ old('borrower_type') === 'mahasiswa' ? 'selected' : '' }}>
                                    Mahasiswa
                                </option>
                                <option value="dosen" {{ old('borrower_type') === 'dosen' ? 'selected' : '' }}>
                                    Dosen / Staf
                                </option>
                            </select>
                            @error('borrower_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="borrower_name">Nama Lengkap *</label>
                                <input type="text"
                                       name="borrower_name"
                                       id="borrower_name"
                                       class="form-control @error('borrower_name') is-invalid @enderror"
                                       maxlength="150"
                                       value="{{ old('borrower_name') }}"
                                       required>
                                @error('borrower_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="borrower_identity">Nomor Induk (NIM/NIP/NIDN) *</label>
                                <input type="text"
                                       name="borrower_identity"
                                       id="borrower_identity"
                                       class="form-control @error('borrower_identity') is-invalid @enderror"
                                       maxlength="100"
                                       value="{{ old('borrower_identity') }}"
                                       required>
                                @error('borrower_identity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="borrower_contact">Nomor Telepon *</label>
                                <input type="text"
                                       name="borrower_contact"
                                       id="borrower_contact"
                                       class="form-control @error('borrower_contact') is-invalid @enderror"
                                       maxlength="50"
                                       value="{{ old('borrower_contact') }}"
                                       required>
                                @error('borrower_contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endauth
                </div>

                {{-- JADWAL --}}
                <h6 class="mb-3">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Jadwal Peminjaman
                </h6>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Tanggal Peminjaman *</label>
                        <input type="date"
                               name="loan_date"
                               class="form-control @error('loan_date') is-invalid @enderror"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('loan_date', date('Y-m-d')) }}"
                               required>
                        @error('loan_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label>Tanggal Pengembalian *</label>
                        <input type="date"
                               name="return_date"
                               id="return_date"
                               class="form-control @error('return_date') is-invalid @enderror"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               value="{{ old('return_date') }}"
                               required>
                        @error('return_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- TUJUAN --}}
                <div class="form-group">
                    <label for="purpose">Tujuan Peminjaman *</label>
                    <textarea name="purpose"
                              id="purpose"
                              class="form-control @error('purpose') is-invalid @enderror"
                              rows="3"
                              maxlength="2000"
                              placeholder="Jelaskan tujuan penggunaan inventaris..."
                              required>{{ old('purpose') }}</textarea>
                    @error('purpose')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                {{-- BARANG --}}
                <h6 class="mb-3">
                    <i class="fas fa-box mr-1"></i>
                    Barang yang Dipinjam
                </h6>

                <div id="item-container">
                    @php
                        $oldItems = old('items', [
                            ['inventory_id' => '', 'quantity' => 1]
                        ]);
                    @endphp

                    @foreach($oldItems as $index => $oldItem)
                        <div class="item-row border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Barang {{ $loop->iteration }}</strong>

                                @if(!$loop->first)
                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            onclick="removeItem(this)">
                                        <i class="fas fa-trash"></i>
                                        Hapus
                                    </button>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>Pilih Inventaris *</label>
                                <select name="items[{{ $index }}][inventory_id]"
                                        class="form-control"
                                        required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($inventories as $inventory)
                                        <option value="{{ $inventory->id }}"
                                            {{ (string) ($oldItem['inventory_id'] ?? '') === (string) $inventory->id ? 'selected' : '' }}>
                                            {{ $inventory->name }}
                                            (Stok tersedia: {{ $inventory->available_quantity }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-0">
                                <label>Jumlah Barang *</label>
                                <input type="number"
                                       name="items[{{ $index }}][quantity]"
                                       class="form-control"
                                       min="1"
                                       value="{{ $oldItem['quantity'] ?? 1 }}"
                                       required>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button"
                        class="btn btn-info btn-sm mb-4"
                        onclick="addItem()">
                    <i class="fas fa-plus"></i>
                    Tambah Barang
                </button>

                <hr>

                {{-- TEMPLATE DAN SURAT --}}
                <h6 class="mb-3">
                    <i class="fas fa-file-alt mr-1"></i>
                    Dokumen Peminjaman
                </h6>

                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-download fa-2x mr-3"></i>
                        <div>
                            <strong>Template Surat Peminjaman</strong>
                            <p class="mb-2">
                                Unduh template surat, lengkapi dokumen,
                                kemudian unggah kembali melalui formulir ini.
                            </p>
                            <a href="{{ route('loans.template') }}"
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-download"></i>
                                Unduh Template Surat
                            </a>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="loan_letter">Upload Surat Peminjaman *</label>
                    <input type="file"
                           name="loan_letter"
                           id="loan_letter"
                           class="form-control-file @error('loan_letter') is-invalid @enderror"
                           accept=".pdf,.doc,.docx"
                           required>
                    @error('loan_letter')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        Format PDF, DOC, atau DOCX. Ukuran maksimal 5 MB.
                    </small>
                </div>

                {{-- CATATAN --}}
                <div class="form-group">
                    <label for="notes">Catatan Tambahan</label>
                    <textarea name="notes"
                              id="notes"
                              class="form-control"
                              rows="3"
                              maxlength="2000"
                              placeholder="Catatan tambahan jika diperlukan...">{{ old('notes') }}</textarea>
                </div>

                <hr>

                <div class="text-right">
                    <a href="{{ url('/') }}" class="btn btn-secondary">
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
    let itemIndex = {{ count($oldItems) }};

    function addItem() {
        const container = document.getElementById('item-container');
        const row = document.createElement('div');

        row.className = 'item-row border rounded p-3 mb-3';

        row.innerHTML = `
            <div class="d-flex justify-content-between mb-2">
                <strong>Barang Tambahan</strong>
                <button type="button"
                        class="btn btn-danger btn-sm"
                        onclick="removeItem(this)">
                    <i class="fas fa-trash"></i>
                    Hapus
                </button>
            </div>

            <div class="form-group">
                <label>Pilih Inventaris *</label>
                <select name="items[${itemIndex}][inventory_id]"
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
                <label>Jumlah Barang *</label>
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

    function removeItem(button) {
        const container = document.getElementById('item-container');

        if (container.querySelectorAll('.item-row').length <= 1) {
            alert('Minimal harus ada satu barang yang dipilih.');
            return;
        }

        button.closest('.item-row').remove();
    }

    const loanDate = document.querySelector('[name="loan_date"]');
    const returnDate = document.getElementById('return_date');

    loanDate.addEventListener('change', function () {
        if (!this.value) return;

        const nextDate = new Date(this.value + 'T00:00:00');
        nextDate.setDate(nextDate.getDate() + 1);

        const minimumReturn = [
            nextDate.getFullYear(),
            String(nextDate.getMonth() + 1).padStart(2, '0'),
            String(nextDate.getDate()).padStart(2, '0')
        ].join('-');

        returnDate.min = minimumReturn;

        if (returnDate.value && returnDate.value <= this.value) {
            returnDate.value = '';
        }
    });
</script>
@endsection
