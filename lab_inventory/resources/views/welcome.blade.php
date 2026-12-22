
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Inventory - Sistem Inventaris Laboratorium</title>

    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #eff6ff, #f8fafc, #e0f2fe);
            color: #1e293b;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            width: 100%;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #1e3a8a;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background: #2563eb;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .nav-login {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
            padding: 10px 22px;
            border: 1px solid #2563eb;
            border-radius: 9px;
            transition: .2s;
        }

        .nav-login:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px 80px;
        }

        .welcome-card {
            width: 100%;
            max-width: 850px;
            background: white;
            border-radius: 24px;
            padding: 65px 50px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(15, 23, 42, .08);
            border: 1px solid #e2e8f0;
        }

        .hero-icon {
            width: 95px;
            height: 95px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            margin: 0 auto 25px;
        }

        .welcome-card h1 {
            font-size: 38px;
            font-weight: 800;
            color: #1e3a8a;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .subtitle {
            font-size: 17px;
            color: #64748b;
            margin-bottom: 15px;
            line-height: 1.7;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.8;
            max-width: 580px;
            margin: 0 auto 35px;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding: 15px 25px;
            min-width: 220px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: .25s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .2);
        }

        .btn-primary:hover {
            background: #1d4ed8;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 1px solid #cbd5e1;
            color: #334155;
            background: white;
        }

        .btn-outline:hover {
            background: #f1f5f9;
            color: #1e3a8a;
            transform: translateY(-2px);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 45px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
        }

        .feature {
            padding: 10px;
        }

        .feature i {
            font-size: 23px;
            color: #2563eb;
            margin-bottom: 12px;
        }

        .feature h4 {
            font-size: 14px;
            margin-bottom: 5px;
            color: #334155;
        }

        .feature p {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .brand {
                font-size: 16px;
            }

            .welcome-card {
                padding: 40px 22px;
            }

            .welcome-card h1 {
                font-size: 29px;
            }

            .subtitle {
                font-size: 15px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-icon">
                <i class="fas fa-boxes"></i>
            </div>
            LAB INVENTORY
        </a>

        <a href="{{ route('login') }}" class="nav-login">
            <i class="fas fa-sign-in-alt"></i>
            Login
        </a>
    </nav>

    {{-- KONTEN UTAMA --}}
    <main class="main">
        <div class="welcome-card">

            <div class="hero-icon">
                <i class="fas fa-boxes"></i>
            </div>

            <h1>LAB INVENTORY</h1>

            <p class="subtitle">
                Sistem Informasi Inventaris dan Peminjaman Laboratorium
            </p>

            <p class="description">
                Selamat datang di sistem informasi inventaris laboratorium.
                Kelola data inventaris, lihat ketersediaan barang, dan
                ajukan peminjaman inventaris dengan mudah melalui satu sistem.
            </p>

            {{-- TOMBOL UTAMA --}}
            <div class="button-group">

                <a href="{{ route('loans.create') }}"
                   class="btn btn-primary">
                    <i class="fas fa-box-open"></i>
                    Peminjaman sebagai Tamu
                </a>

                <a href="{{ route('login') }}"
                   class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </a>

            </div>

            {{-- FITUR --}}
            <div class="features">

                <div class="feature">
                    <i class="fas fa-box"></i>
                    <h4>Inventaris</h4>
                    <p>Informasi data inventaris laboratorium.</p>
                </div>

                <div class="feature">
                    <i class="fas fa-exchange-alt"></i>
                    <h4>Peminjaman</h4>
                    <p>Pengajuan peminjaman barang dengan mudah.</p>
                </div>

                <div class="feature">
                    <i class="fas fa-clipboard-check"></i>
                    <h4>Pengelolaan</h4>
                    <p>Pengelolaan inventaris secara terintegrasi.</p>
                </div>

            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer>
        &copy; {{ date('Y') }} Lab Inventory. All Rights Reserved.
    </footer>

</body>
</html>
