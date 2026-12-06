
@extends('admin.layout')

@section('title', 'Dashboard Admin - Smart Cafe')

@section('content')

<!-- JUDUL -->
<div class="page-title">
    <h1>Selamat Datang, Admin!</h1>
    <p>Kelola menu, data pengguna, dan meja Smart Cafe.</p>
    <div class="title-line"></div>
</div>

<!-- STATISTIK -->
<div class="stats">

    <!-- TOTAL MENU -->
    <div class="stat">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" width="28" height="28"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 8h13v7a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8Z"/>
                <path d="M17 10h2a2 2 0 0 1 0 4h-2"/>
                <path d="M8 3c-1 1 1 2 0 3"/>
                <path d="M12 3c-1 1 1 2 0 3"/>
            </svg>
        </div>

        <div class="stat-content">
            <div class="stat-title">Total Menu</div>
            <div class="stat-number">-</div>
        </div>

        <div class="stat-arrow">
            <svg viewBox="0 0 24 24" width="20" height="20"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M7 17 17 7"/>
                <path d="M7 7h10v10"/>
            </svg>
        </div>
    </div>

    <!-- TOTAL PENGGUNA -->
    <div class="stat">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" width="28" height="28"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>

        <div class="stat-content">
            <div class="stat-title">Total Pengguna</div>
            <div class="stat-number">-</div>
        </div>

        <div class="stat-arrow">
            <svg viewBox="0 0 24 24" width="20" height="20"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>
        </div>
    </div>

    <!-- TOTAL KASIR -->
    <div class="stat">
        <div class="stat-icon stat-icon-success">
            <svg viewBox="0 0 24 24" width="28" height="28"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                <path d="M9 14h6"/>
            </svg>
        </div>

        <div class="stat-content">
            <div class="stat-title">Total Kasir</div>
            <div class="stat-number">-</div>
        </div>

        <div class="stat-arrow">
            <svg viewBox="0 0 24 24" width="20" height="20"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M7 17 17 7"/>
                <path d="M7 7h10v10"/>
            </svg>
        </div>
    </div>

</div>

<!-- CARD MENU ADMIN -->
<div class="card">

    <div class="card-header">
        <div class="card-title-wrapper">

            <div class="card-title-icon">
                <svg viewBox="0 0 24 24" width="23" height="23"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="4" width="6" height="6" rx="1"/>
                    <rect x="14" y="4" width="6" height="6" rx="1"/>
                    <rect x="4" y="14" width="6" height="6" rx="1"/>
                    <rect x="14" y="14" width="6" height="6" rx="1"/>
                </svg>
            </div>

            <div class="card-title">Menu Admin</div>
        </div>
    </div>

    <!-- MENU ADMIN -->
    <div class="admin-menu-grid">

        <!-- KELOLA MENU -->
        <a href="{{ route('admin.menu') }}" class="admin-menu-card">

            <div class="admin-menu-icon">
                <svg viewBox="0 0 24 24" width="32" height="32"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8h13v7a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8Z"/>
                    <path d="M17 10h2a2 2 0 0 1 0 4h-2"/>
                    <path d="M8 3c-1 1 1 2 0 3"/>
                    <path d="M12 3c-1 1 1 2 0 3"/>
                </svg>
            </div>

            <div class="admin-menu-title">Kelola Menu</div>

            <div class="admin-menu-description">
                Tambah, ubah, dan hapus menu cafe.
            </div>
        </a>

        <!-- KELOLA DATA PENGGUNA -->
        <a href="{{ route('admin.pengguna') }}" class="admin-menu-card">

            <div class="admin-menu-icon">
                <svg viewBox="0 0 24 24" width="32" height="32"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>

            <div class="admin-menu-title">Kelola Data Pengguna</div>

            <div class="admin-menu-description">
                Mengelola akun Admin dan Kasir.
            </div>
        </a>

        <!-- KELOLA MEJA -->
        <a href="{{ route('admin.meja') }}" class="admin-menu-card">

            <div class="admin-menu-icon">
                <svg viewBox="0 0 24 24" width="32" height="32"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10h18"/>
                    <path d="M5 10V7h14v3"/>
                    <path d="M6 10v10"/>
                    <path d="M18 10v10"/>
                    <path d="M3 20h18"/>
                </svg>
            </div>

            <div class="admin-menu-title">Kelola Meja</div>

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
        <svg viewBox="0 0 24 24" width="28" height="28"
             fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 8h13v7a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8Z"/>
            <path d="M17 10h2a2 2 0 0 1 0 4h-2"/>
            <path d="M8 3c-1 1 1 2 0 3"/>
        </svg>
    </div>

    <div class="bottom-quote-text">
        <span>Kelola cafe dengan</span>
        <span>lebih mudah dan teratur</span>
    </div>

</div>

@endsection