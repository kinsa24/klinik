<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Obat')</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4f8; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a5f 0%, #2d6a9f 100%);
            width: 240px;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            margin: 2px 8px;
            padding: 10px 16px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: #fff;
        }
        .sidebar .nav-link i { margin-right: 8px; }
        .sidebar-brand {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            padding: 20px 20px 10px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 12px;
        }
        .main-content {
            margin-left: 240px;
            padding: 24px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }
        .badge-pill { border-radius: 50px; }
        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: #fff;
        }
        .stat-card.bg-primary { background: linear-gradient(135deg, #667eea, #764ba2) !important; }
        .stat-card.bg-success { background: linear-gradient(135deg, #11998e, #38ef7d) !important; }
        .stat-card.bg-warning { background: linear-gradient(135deg, #f7971e, #ffd200) !important; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
    <div class="sidebar-brand">
        <i class="bi bi-capsule-pill"></i> PilReminder
    </div>
    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('obat.index') }}"
           class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}">
            <i class="bi bi-capsule"></i> Data Obat
        </a>
        <a href="{{ route('dashboard.riwayat') }}"
           class="nav-link {{ request()->routeIs('dashboard.riwayat') ? 'active' : '' }}">
            <i class="bi bi-calendar-week"></i> Riwayat Mingguan
        </a>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
