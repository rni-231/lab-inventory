
@extends('layouts.app')

@section('title', isset($inventory) ? 'Edit Barang' : 'Tambah Barang')

@section('content')

@php
    $editing = isset($inventory);
@endphp

<div class="section-header">
    <h1>{{ $editing ? 'Edit Barang' : 'Tambah Barang' }}</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Formulir Inventaris Laboratorium</h4>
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

            <form
                action="{{ $editing ? route('inventories.update', $inventory->id) : route('inventories.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                @if($editing)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label>Kode Barang</label>
                    <input
                        type="text"
                        name="code"
                        class="form-control"
                        value="{{ old('code', $inventory->code ?? '') }}"
                        placeholder="Contoh: LAB-001"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $inventory->name ?? '') }}"
                        placeholder="Contoh: Mikroskop"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $category)
<<<<<<< HEAD
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $inventory->category_id ?? '') == $category->id ? 'selected' : '' }}
                            >
=======
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $inventory->category_id ?? '') == $category->id ? 'selected' : '' }}>
>>>>>>> 7a46536d7a7c4a75049413b0a4d69827feeab7e8
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <select name="location_id" class="form-control" required>
                        <option value="">-- Pilih Lokasi --</option>

                        @foreach($locations as $location)
<<<<<<< HEAD
                            <option
                                value="{{ $location->id }}"
                                {{ old('location_id', $inventory->location_id ?? '') == $location->id ? 'selected' : '' }}
                            >
                                {{ $location->name }}
                                @if($location->building)
                                    - {{ $location->building }}
                                @endif
                                @if($location->floor)
                                    - {{ $location->floor }}
                                @endif
=======
                            <option value="{{ $location->id }}"
                                {{ old('location_id', $inventory->location_id ?? '') == $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                                ({{ $location->building ?? '-' }},
                                {{ $location->floor ?? '-' }})
>>>>>>> 7a46536d7a7c4a75049413b0a4d69827feeab7e8
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Barang</label>
                    <input
                        type="number"
                        name="total_quantity"
                        class="form-control"
                        min="1"
                        value="{{ old('total_quantity', $inventory->total_quantity ?? 1) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Kondisi Barang</label>
                    <select name="condition" class="form-control" required>
                        <option value="baik"
                            {{ old('condition', $inventory->condition ?? 'baik') == 'baik' ? 'selected' : '' }}>
                            Baik
                        </option>

                        <option value="rusak_ringan"
                            {{ old('condition', $inventory->condition ?? '') == 'rusak_ringan' ? 'selected' : '' }}>
                            Rusak Ringan
                        </option>

                        <option value="rusak_berat"
                            {{ old('condition', $inventory->condition ?? '') == 'rusak_berat' ? 'selected' : '' }}>
                            Rusak Berat
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Foto Barang</label>
                    <input
                        type="file"
                        name="photo"
                        class="form-control-file"
                        accept="image/*"
                    >

                    @if($editing && $inventory->photo)
                        <div class="mt-3">
                            <img
                                src="{{ asset('storage/' . $inventory->photo) }}"
                                alt="Foto barang"
                                width="150"
                                style="object-fit: cover; border-radius: 8px;"
                            >
                        </div>
                    @endif

                    <small class="text-muted">
                        Format gambar maksimal 2 MB.
                    </small>
                </div>

                <div class="form-group">
                    <label>Deskripsi Barang</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan deskripsi barang..."
                    >{{ old('description', $inventory->description ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Keterangan Kondisi</label>
                    <input
                        type="text"
                        name="desc_state"
                        class="form-control"
                        value="{{ old('desc_state', $inventory->desc_state ?? '') }}"
                        placeholder="Contoh: Berfungsi normal"
                    >
                </div>

                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            class="custom-control-input"
                            id="is_active"
                            {{ old('is_active', $inventory->is_active ?? true) ? 'checked' : '' }}
                        >

                        <label class="custom-control-label" for="is_active">
                            Aktif dan bisa dipinjam
                        </label>
                    </div>
                </div>

                <hr>

                <div class="text-right">
                    <a href="{{ route('inventories.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Barang' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
