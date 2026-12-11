
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard LostnFound')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #37517e;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            z-index: 1000;
            box-shadow: 2px 0 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .profile {
            text-align: center;
            padding: 10px 0 25px;
        }

        .profile-icon {
            width: 65px;
            height: 65px;
            background: #eaf6fc;
            color: #37517e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 12px;
        }

        .profile h6 {
            font-weight: 700;
            color: #37517e;
            margin-bottom: 4px;
        }

        .profile small {
            color: #9ca3af;
        }

        .menu-title {
            font-size: 11px;
            font-weight: 700;
            color: #a0a8b5;
            margin: 20px 10px 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #eaf6fc;
            color: #37517e;
        }

        .sidebar a.active {
            font-weight: 600;
        }

        .logout-link {
            color: #dc5555 !important;
            margin-top: 25px;
        }

        .logout-link:hover {
            background: #fff0f0 !important;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 25px 30px;
            background: #f4f6fa;
        }

        /* TOPBAR */
        .topbar {
            background: #ffffff;
            border-radius: 12px;
            padding: 15px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .topbar h5 {
            color: #37517e;
            font-weight: 700;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #37517e;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info i {
            font-size: 27px;
        }

        .mobile-toggle {
            display: none;
            border: none;
            background: transparent;
            color: #37517e;
            font-size: 24px;
        }

        /* CONTENT */
        .content {
            padding: 5px 0;
        }

        .content h3 {
            color: #37517e;
        }

        .content p {
            color: #6c757d;
        }

        .content .card {
            border: none;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .content .card-header {
            border-bottom: 1px solid #edf0f4;
            border-radius: 13px 13px 0 0;
        }

        .content .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .content .table thead th {
            background: #ffffff;
            color: #37517e;
            font-size: 13px;
            font-weight: 700;
            padding: 16px 14px;
            white-space: nowrap;
            border-bottom: 2px solid #e9edf3;
        }

        .content .table tbody td {
            padding: 15px 14px;
            font-size: 13px;
            color: #475569;
            border-color: #edf0f4;
        }

        .content .table tbody tr:nth-child(even) {
            background: #f8f9fc;
        }

        .content .table tbody tr:hover {
            background: #eef6fc;
        }

        /* MOBILE */
        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .mobile-toggle {
                display: block;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 999;
            }

            .topbar {
                padding: 13px 15px;
            }
        }
        /* Menyamakan posisi kolom tabel dashboard user */
        .user-dashboard table {
            width: 100%;
            table-layout: fixed;
        }

        .user-dashboard table th,
        .user-dashboard table td {
            width: 16.66%;
        }
        @media (max-width: 768px) {
        .detail-text {
            display: none;
        }

        .dashboard-detail-btn {
            width: 42px;
            height: 42px;
            padding: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dashboard-detail-btn i {
            margin: 0 !important;
        }
    }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="profile">
            <div class="profile-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <h6>{{ session('nama', 'User') }}</h6>
            <small>LostnFound Member</small>
        </div>

        <hr class="text-secondary opacity-25">

        <div class="menu-title">MENU UTAMA</div>
            <a href="{{ route('home') }}">
                <i class="bi bi-house-door"></i>
                Beranda Utama
            </a>
            <hr class="text-secondary opacity-25 mt-4">
            <a href="{{ route('user.dashboard') }}"
            class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="{{ route('user.barang-hilang.create') }}"
            class="{{ request()->routeIs('user.barang-hilang.create') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-plus"></i>
                Lapor Barang Hilang
            </a>

            <a href="{{ route('user.barang-temuan.create') }}"
            class="{{ request()->routeIs('user.barang-temuan.create') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                Lapor Barang Temuan
            </a>

            <a href="{{ route('user.barang-hilang.index') }}"
            class="{{ request()->routeIs('user.barang-hilang.*') && !request()->routeIs('user.barang-hilang.create') ? 'active' : '' }}">
                <i class="bi bi-search"></i>
                Barang Hilang Saya
            </a>

            <a href="{{ route('user.barang-temuan.index') }}"
            class="{{ request()->routeIs('user.barang-temuan.*') && !request()->routeIs('user.barang-temuan.create') ? 'active' : '' }}">
                <i class="bi bi-archive"></i>
                Barang Temuan Saya
            </a>

            <hr class="text-secondary opacity-25 mt-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="btn w-100 text-start logout-link"
                        style="font-size: 14px;">
                    <i class="bi bi-box-arrow-left me-2"></i>
                    Logout
                </button>
            </form>

        </aside>

    <div class="sidebar-overlay" id="overlay"></div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="mobile-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>

                <h5>@yield('page-title', 'Dashboard')</h5>
            </div>

            <div class="user-info">
                <i class="bi bi-person-circle"></i>
                <span>{{ session('nama', 'User') }}</span>
            </div>

        </div>

        <div class="content">
            @yield('content')
        </div>

    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menuToggle');

        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
