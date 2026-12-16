@extends('layouts.app')

@section('title', 'User Dashboard')

@section('page-title', 'Dashboard')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Welcome, {{ Auth::user()->name }}!</h4>
        </div>

        <div class="card-body">
            @if (Auth::user()->hasRole('mahasiswa'))
                <p>Role: Mahasiswa</p>
                <p>NIM: {{ Auth::user()->nim ?? '-' }}</p>
            @elseif (Auth::user()->hasRole('dosen'))
                <p>Role: Dosen</p>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>
        </div>
    </div>
@endsection