
@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah Akun Pengguna</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            @include('admin.users._form')

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-light">
                Batal
            </a>
        </form>
    </div>
</div>
@endsection
