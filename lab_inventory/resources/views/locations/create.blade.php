@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Tambah Lokasi</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('locations.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Laboratorium Komputer"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gedung</label>
                    <input type="text" name="building"
                           class="form-control"
                           value="{{ old('building') }}"
                           placeholder="Contoh: Gedung A">
                </div>

                <div class="mb-3">
                    <label class="form-label">Lantai</label>
                    <input type="text" name="floor"
                           class="form-control"
                           value="{{ old('floor') }}"
                           placeholder="Contoh: Lantai 2">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                </div>

                <a href="{{ route('locations.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Lokasi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection