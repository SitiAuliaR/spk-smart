<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LPPM-SMART</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ================= SIDEBAR MODERN ================= */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #032e1b, #036548);
            color: #ffffff;
            z-index: 1000;
        }

        .sidebar .brand {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar ul {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: #cfd2dc;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar ul li a:hover {
            background-color: rgba(255,255,255,0.08);
            color: #ffffff;
        }

        .sidebar ul li a.active {
            background-color: rgba(255,255,255,0.12);
            border-left: 4px solid #198754;
            color: #ffffff;
        }

        /* ================= MAIN ================= */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* ================= TOPBAR ================= */
        .topbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 25px;
        }

        .page-content {
            padding: 25px;
        }

        /* ================= PRIMARY → HIJAU ================= */
        :root {
            --bs-primary: #198754;
            --bs-primary-rgb: 25, 135, 84;
        }

        /* BUTTON PRIMARY */
        .btn-primary {
            background-color: #198754 !important;
            border-color: #198754 !important;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: #157347 !important;
            border-color: #157347 !important;
        }

        /* BUTTON OUTLINE PRIMARY */
        .btn-outline-primary {
            color: #198754 !important;
            border-color: #198754 !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary.active {
            background-color: #198754 !important;
            color: #ffffff !important;
            border-color: #198754 !important;
        }

        /* BACKGROUND PRIMARY */
        .bg-primary {
            background-color: #198754 !important;
        }

        /* TEXT PRIMARY */
        .text-primary {
            color: #198754 !important;
        }

        /* BADGE PRIMARY */
        .badge.bg-primary {
            background-color: #198754 !important;
        }


        .stat-icon {
            font-size: 42px;
            line-height: 1;
            opacity: 0.9;
        }
    </style>
</head>

<body>

{{-- ================= SIDEBAR ================= --}}
<div class="sidebar">
    <div class="brand">
        <i class="bi bi-speedometer2"></i>
        <span>LPPM-SMART</span>
    </div>

    <ul>
        {{-- DASHBOARD (SEMUA ROLE) --}}
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- ALTERNATIF (ADMIN & PAKAR) --}}
        <li>
            <a href="{{ route('alternatives.index') }}" class="{{ request()->routeIs('alternatives.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Alternatif</span>
            </a>
        </li>

        {{-- KHUSUS ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('variabel.index') }}" class="{{ request()->routeIs('variabel.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i>
                    <span>Kriteria</span>
                </a>
            </li>

            <li>
                <a href="{{ route('perangkingan.index') }}" class="{{ request()->routeIs('perangkingan.*') ? 'active' : '' }}">
                    <i class="bi bi-award"></i>
                    <span>Hasil Akhir</span>
                </a>
            </li>
        @endif

        {{-- KHUSUS PAKAR --}}
        @if(auth()->user()->role === 'pakar1')
            <li>
                <a href="{{ route('penilaian.index') }}" class="{{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Penilaian</span>
                </a>
            </li>
        @endif
    </ul>

</div>

{{-- ================= MAIN ================= --}}
<div class="main-content">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="dropdown">
            <button class="btn btn-secondary rounded-circle" data-bs-toggle="dropdown">
                <i class="bi bi-person-fill"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li class="px-3 py-2 text-muted small">
                    {{ Auth::user()->name }}
                </li>

                <li>
                    <a class="dropdown-item" href="{{ route('profile') }}">
                        <i class="bi bi-person me-2"></i> Profile
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="{{ route('settings') }}">
                        <i class="bi bi-gear me-2"></i> Pengaturan
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>


        </div>
    </div>
        {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERT ERROR VALIDATION --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- CONTENT --}}
    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>