@extends('layouts.app')

@section('page-title', 'Detail Pengguna')

@section('content')
<div class="section-header">
    <h1>Detail Pengguna</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Informasi Akun Pengguna</h4>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nama</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>NIM / NIDN</th>
                    <td>{{ $user->nim ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nomor Telepon</th>
                    <td>{{ $user->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="badge badge-primary">
                                {{ ucfirst($role->name) }}
                            </span>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Dibuat</th>
                    <td>{{ $user->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>{{ $user->updated_at?->format('d-m-Y H:i') ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="card-footer text-right">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                Edit Pengguna
            </a>
        </div>
    </div>
</div>
@endsection
