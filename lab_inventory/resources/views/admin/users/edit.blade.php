
@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Akun Pengguna</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.users._form')

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-light">
                Batal
            </a>
        </form>
    </div>
</div>
@endsection
