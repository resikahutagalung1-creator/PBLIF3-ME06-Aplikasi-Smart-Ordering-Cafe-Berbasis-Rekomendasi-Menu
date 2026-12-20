
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Smart Cafe</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        /* Menu Admin: 3 kartu dalam 1 baris */
        .admin-menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .admin-menu-card {
            min-width: 0;
        }

        @media (max-width: 900px) {
            .admin-menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .admin-menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- LOGO -->
        <div class="logo">
            <div class="logo-icon">
                <i class="fa-solid fa-mug-hot"></i>
            </div>

            <div class="logo-text">
                <div class="logo-title">SMART CAFE</div>
                <div class="logo-subtitle">Smart Ordering Cafe</div>
            </div>
        </div>

        <!-- MENU SIDEBAR -->
        <ul class="sidebar-menu">

            <!-- DASHBOARD -->
            <li>
                <a href="{{ route('admin.dashboard') }}" class="active">
                    <span class="menu-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>

            <!-- KELOLA MENU -->
            <li>
                <a href="{{ route('admin.menu') }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-list"></i>
                    </span>
                    <span class="menu-text">Kelola Menu</span>
                </a>
            </li>

            <!-- KELOLA DATA PENGGUNA -->
            <li>
                <a href="{{ route('admin.pengguna') }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <span class="menu-text">Kelola Data Pengguna</span>
                </a>
            </li>

            <!-- KELOLA MEJA -->
            <li>
                <a href="{{ route('admin.meja') }}">
                    <span class="menu-icon">
                        <i class="fa-solid fa-table-cells"></i>
                    </span>
                    <span class="menu-text">Kelola Meja</span>
                </a>
            </li>

        </ul>

        <!-- BAGIAN BAWAH SIDEBAR -->
        <div class="sidebar-bottom">

            <div class="sidebar-coffee">
                <i class="fa-solid fa-mug-hot"></i>
            </div>

            <div>Admin</div>
            <div>Smart Cafe</div>

            <div class="sidebar-bottom-line"></div>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- TOP BAR -->
        <div class="top-bar">
            <div class="staff">
                <div class="staff-icon">
                    <i class="fa-solid fa-user"></i>
                </div>

                <span>
                    Admin
                </span>

                <a
                    href="/admin/logout"
                    style="
                        margin-left: 15px;
                        color: #df4040;
                        text-decoration: none;
                        font-weight: 600;
                    "
                >
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <!-- JUDUL -->
            <div class="page-title">

                <h1>Selamat Datang, Admin!</h1>

                <p>
                    Kelola menu, data pengguna, dan meja Smart Cafe.
                </p>

                <div class="title-line"></div>

            </div>

            <!-- STATISTIK -->
            <div class="stats">

                <!-- TOTAL MENU -->
                <div class="stat">

                    <div class="stat-icon">
                        <i class="fa-solid fa-mug-hot"></i>
                    </div>

                    <div class="stat-content">

                        <div class="stat-title">
                            Total Menu
                        </div>

                        <div class="stat-number">
                            {{ $totalMenu }}
                        </div>

                    </div>

                    <div class="stat-arrow">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </div>

                </div>

                <!-- TOTAL PENGGUNA -->
                <div class="stat">

                    <div class="stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="stat-content">

                        <div class="stat-title">
                            Total Pengguna
                        </div>

                        <div class="stat-number">
                            {{ $totalPengguna }}
                        </div>

                    </div>

                    <div class="stat-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>

                </div>

                <!-- TOTAL MEJA -->
                <div class="stat">

                    <div class="stat-icon stat-icon-success">
                        <i class="fa-solid fa-table-cells"></i>
                    </div>

                    <div class="stat-content">

                        <div class="stat-title">
                            Total Meja
                        </div>

                        <div class="stat-number">
                            {{ $totalMeja }}
                        </div>

                    </div>

                    <div class="stat-arrow">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </div>

                </div>

            </div>

            <!-- CARD MENU ADMIN -->
            <div class="card">

                <!-- HEADER CARD -->
                <div class="card-header">

                    <div class="card-title-wrapper">

                        <div class="card-title-icon">
                            <i class="fa-solid fa-list"></i>
                        </div>

                        <div class="card-title">
                            Menu Admin
                        </div>

                    </div>

                </div>

                <!-- MENU ADMIN -->
                <div class="admin-menu-grid">

                    <!-- KELOLA MENU -->
                    <a href="{{ route('admin.menu') }}" class="admin-menu-card">

                        <div class="admin-menu-icon">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>

                        <div class="admin-menu-title">
                            Kelola Menu
                        </div>

                        <div class="admin-menu-description">
                            Tambah, ubah, dan hapus menu cafe.
                        </div>

                    </a>

                    <!-- KELOLA DATA PENGGUNA -->
                    <a href="{{ route('admin.pengguna') }}" class="admin-menu-card">

                        <div class="admin-menu-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div class="admin-menu-title">
                            Kelola Data Pengguna
                        </div>

                        <div class="admin-menu-description">
                            Mengelola akun Admin dan Kasir.
                        </div>

                    </a>

                    <!-- KELOLA MEJA -->
                    <a href="{{ route('admin.meja') }}" class="admin-menu-card">

                        <div class="admin-menu-icon">
                            <i class="fa-solid fa-table-cells"></i>
                        </div>

                        <div class="admin-menu-title">
                            Kelola Meja
                        </div>

                        <div class="admin-menu-description">
                            Melihat status meja dan mengatur meja
                            yang tersedia kembali.
                        </div>

                    </a>

                </div>

            </div>

            <!-- QUOTE -->
            <div class="bottom-quote">

                <div class="bottom-quote-icon">
                    <i class="fa-solid fa-mug-hot"></i>
                </div>

                <div class="bottom-quote-text">

                    <span>
                        Kelola cafe dengan
                    </span>

                    <span>
                        lebih mudah dan teratur
                        <i class="fa-solid fa-heart"></i>
                    </span>

                </div>

            </div>

        </div>

    </main>

</div>

</body>

</html>
