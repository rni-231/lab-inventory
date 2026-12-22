
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>@yield('title', 'Lab Inventory')</title>

    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
</head>

<body>
<div id="app">
    <div class="main-wrapper main-wrapper-1">

        <div class="navbar-bg"></div>

        {{-- NAVBAR --}}
        <nav class="navbar navbar-expand-lg main-navbar">
            <form class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li>
                        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
                            <i class="fas fa-bars"></i>
                        </a>
                    </li>
                </ul>
            </form>

            <ul class="navbar-nav navbar-right">
                @auth
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown"
                           class="nav-link dropdown-toggle nav-link-lg nav-link-user">

                            <img alt="image"
                                 src="{{ asset('assets/img/avatar/avatar-1.png') }}"
                                 class="rounded-circle mr-1">

                            <div class="d-sm-none d-lg-inline-block">
                                Halo, {{ Auth::user()->name }}
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right">

                            <div class="dropdown-title">
                                @if (Auth::user()->hasRole('admin'))
                                    Administrator
                                @elseif (Auth::user()->hasRole('dosen'))
                                    Dosen
                                @elseif (Auth::user()->hasRole('mahasiswa'))
                                    Mahasiswa
                                @endif
                            </div>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="dropdown-item has-icon text-danger">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Keluar
                                </button>
                            </form>

                        </div>
                    </li>
                @endauth
            </ul>
        </nav>

        {{-- SIDEBAR --}}
        <div class="main-sidebar sidebar-style-2">
            <aside id="sidebar-wrapper">

                <div class="sidebar-brand">
                    <a href="{{ Auth::check() && Auth::user()->hasRole('admin') ? route('admin.dashboard') : (Auth::check() ? route('user.dashboard') : url('/')) }}">
                        Lab Inventory
                    </a>
                </div>

                <div class="sidebar-brand sidebar-brand-sm">
                    <a href="{{ url('/') }}">LI</a>
                </div>

                <ul class="sidebar-menu">

                    {{-- ================================== --}}
                    {{-- SIDEBAR ADMIN --}}
                    {{-- ================================== --}}

                    @if (Auth::check() && Auth::user()->hasRole('admin'))

                        <li class="menu-header">ADMINISTRASI</li>

                        <li>
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-fire"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="menu-header">DATA MASTER</li>

                        <li>
                            <a class="nav-link" href="{{ route('inventories.index') }}">
                                <i class="fas fa-box"></i>
                                <span>Inventaris</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.inventories.damaged') }}">
                                <i class="fas fa-tools"></i>
                                <span>Perbaikan Barang</span>
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" href="{{ route('categories.index') }}">
                                <i class="fas fa-tags"></i>
                                <span>Kategori</span>
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" href="{{ route('locations.index') }}">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Lokasi</span>
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" href="{{ route('users.index') }}">
                                <i class="fas fa-users"></i>
                                <span>Manajemen Pengguna</span>
                            </a>
                        </li>

                        <li class="menu-header">TRANSAKSI</li>

                        <li>
                            <a class="nav-link" href="{{ route('loans.index') }}">
                                <i class="fas fa-exchange-alt"></i>
                                <span>Peminjaman</span>
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" href="{{ route('loans.history') }}">
                                <i class="fas fa-history"></i>
                                <span>Riwayat Peminjaman</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.inventories.repair-history') }}">
                                <i class="fas fa-history"></i>
                                <span>Riwayat Perbaikan</span>
                            </a>
                        </li>

                        {{-- LAYANAN ADMINISTRASI --}}
                        <li class="menu-header">LAYANAN ADMINISTRASI</li>

                        <li>
                            <a class="nav-link" href="{{ route('admin.lab-clearance.index') }}">
                                <i class="fas fa-file-signature"></i>
                                <span>Surat Bebas Laboratorium</span>
                            </a>
                        </li>

                    {{-- ================================== --}}
                    {{-- SIDEBAR DOSEN --}}
                    {{-- ================================== --}}

                    @elseif (Auth::check() && Auth::user()->hasRole('dosen'))

                        <li class="menu-header">MENU DOSEN</li>

                        <li>
                            <a class="nav-link" href="{{ route('user.dashboard') }}">
                                <i class="fas fa-fire"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="menu-header">INVENTARIS</li>

                        <li>
                            <a class="nav-link" href="{{ route('user.inventories.index') }}">
                                <i class="fas fa-box"></i>
                                <span>Inventaris</span>
                            </a>
                        </li>

                        <li class="menu-header">TRANSAKSI</li>

                        <li>
                            <a class="nav-link" href="{{ route('loans.index') }}">
                                <i class="fas fa-exchange-alt"></i>
                                <span>Peminjaman</span>
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" href="{{ route('loans.history') }}">
                                <i class="fas fa-history"></i>
                                <span>Riwayat Peminjaman</span>
                            </a>
                        </li>

                    {{-- ================================== --}}
                    {{-- SIDEBAR MAHASISWA --}}
                    {{-- ================================== --}}

                    @elseif (Auth::check() && Auth::user()->hasRole('mahasiswa'))

                        <li class="menu-header">MENU MAHASISWA</li>

                        <li>
                            <a class="nav-link" href="{{ route('user.dashboard') }}">
                                <i class="fas fa-fire"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="menu-header">INVENTARIS</li>

                        <li>
                            <a class="nav-link" href="{{ route('user.inventories.index') }}">
                                <i class="fas fa-box"></i>
                                <span>Inventaris</span>
                            </a>
                        </li>

                        <li class="menu-header">TRANSAKSI</li>

                        <li>
                            <a class="nav-link" href="{{ route('loans.index') }}">
                                <i class="fas fa-exchange-alt"></i>
                                <span>Peminjaman</span>
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" href="{{ route('loans.history') }}">
                                <i class="fas fa-history"></i>
                                <span>Riwayat Peminjaman</span>
                            </a>
                        </li>

                    @endif

                </ul>
            </aside>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="main-content">
            <section class="section">

                <div class="section-header">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="section-body">
                    @yield('content')
                </div>

            </section>
        </div>

        {{-- FOOTER --}}
        <footer class="main-footer">
            <div class="footer-left">
                Copyright &copy; {{ date('Y') }} Lab Inventory
            </div>
        </footer>

    </div>
</div>

{{-- JAVASCRIPT --}}
<script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
<script src="{{ asset('assets/modules/popper.js') }}"></script>
<script src="{{ asset('assets/modules/tooltip.js') }}"></script>
<script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
<script src="{{ asset('assets/modules/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/stisla.js') }}"></script>
<script src="{{ asset('assets/js/scripts.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>

@stack('scripts')

</body>
</html>
