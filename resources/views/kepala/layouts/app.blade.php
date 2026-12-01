<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bank Bahari')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #333;
        }

        /* =========================
           LAYOUT
        ========================= */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR
        ========================= */
        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #0b1472ff, #07115dff);
            color: white;
            padding: 28px 20px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .brand {
            padding: 0 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.2);
            margin-bottom: 25px;
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: rgba(255,255,255,.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .brand h2 {
            font-size: 21px;
        }

        .brand p {
            font-size: 11px;
            margin-top: 5px;
            opacity: .8;
        }

        /* =========================
           MENU
        ========================= */
        .menu-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: .65;
            padding: 0 10px;
            margin-bottom: 10px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: white;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 9px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,.12);
        }

        .menu a.active {
            background: white;
            color: #11117eff;
            font-weight: bold;
        }

        .menu-icon {
            width: 25px;
            text-align: center;
            font-size: 17px;
        }

        /* =========================
           USER
        ========================= */
        .sidebar-user {
            position: absolute;
            left: 20px;
            right: 20px;
            bottom: 25px;
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 18px;
        }

        .user-name {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .user-role {
            font-size: 11px;
            opacity: .75;
            margin-bottom: 15px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: white;
            color: #0d0873ff;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #eaf5ee;
        }

        /* =========================
           CONTENT
        ========================= */
        .content {
            margin-left: 270px;
            width: calc(100% - 270px);
            padding: 40px 45px;
        }

        /* =========================
           RESPONSIVE
        ========================= */
        @media(max-width: 750px) {
            .sidebar {
                width: 220px;
            }

            .content {
                margin-left: 220px;
                width: calc(100% - 220px);
                padding: 25px;
            }
        }

        @media(max-width: 550px) {
            .layout {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .sidebar-user {
                position: static;
                margin-top: 30px;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 25px 15px;
            }
        }

    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-top">
                <div class="brand-icon">
                    <img src="{{ asset('storage/images/bpr1.jpeg') }}" alt="Logo">
                </div>
                <div>
                    <h2>Bank Bahari</h2>
                    <p>Sistem Informasi Monitoring Tabungan Bank Bahari (SIMBAH)</p>
                </div>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>

        <div class="menu">

            <a href="{{ route('kepala.dashboard') }}"
               class="{{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">🏠</span>
                Dashboard
            </a>

            <a href="{{ route('kepala.nasabah') }}"
               class="{{ request()->routeIs('kepala.nasabah') ? 'active' : '' }}">
                <span class="menu-icon">👥</span>
                Data Nasabah
            </a>

            <a href="{{ route('kepala.ao.index') }}"
                class="{{ request()->routeIs('kepala.ao.*') ? 'active' : '' }}">
                    <span class="menu-icon">👤</span>
                    Daftar AO Dana
            </a>

            <a href="{{ route('kepala.rekap') }}"
               class="{{ request()->routeIs('kepala.rekap') ? 'active' : '' }}">
                <span class="menu-icon">📋</span>
                Daftar Rekap Tabungan
            </a>

            <a href="{{ route('kepala.rekap.create') }}"
               class="{{ request()->routeIs('kepala.rekap.create') ? 'active' : '' }}">
                <span class="menu-icon">📝</span>
                Tambah Rekap Tabungan
            </a>

            <a href="{{ route('kepala.pemantauan') }}"
               class="{{ request()->routeIs('kepala.pemantauan') ? 'active' : '' }}">
                <span class="menu-icon">📊</span>
                Pemantauan AO Dana
            </a>

            <a href="{{ route('kepala.target') }}"
               class="{{ request()->routeIs('kepala.target') ? 'active' : '' }}">
                <span class="menu-icon">🎯</span>
                Target AO Dana
            </a>

        </div>

        <div class="sidebar-user">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">Kepala Bidang Bisnis</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn">Logout</button>
            </form>
        </div>

    </aside>

    {{-- CONTENT --}}
    <main class="content">
        @yield('content')
    </main>

</div>

</body>
</html>