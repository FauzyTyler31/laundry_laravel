<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Laundry Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --accent: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-bg: #0f172a;
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --text: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            text-decoration: none;
        }

        .sidebar-brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white;
            flex-shrink: 0;
        }

        .sidebar-brand-text { color: white; }
        .sidebar-brand-text .name { font-size: 16px; font-weight: 700; line-height: 1.2; }
        .sidebar-brand-text .sub { font-size: 11px; color: #94a3b8; }

        .sidebar-nav { padding: 16px 12px; flex: 1; }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #475569;
            padding: 12px 8px 6px;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-item-link:hover {
            background: rgba(255,255,255,0.06);
            color: #e2e8f0;
        }

        .nav-item-link.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 4px 12px rgba(99,102,241,0.35);
        }

        .nav-item-link i { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: white;
            flex-shrink: 0;
        }

        .user-info .user-name { font-size: 13px; font-weight: 600; color: #e2e8f0; }
        .user-info .user-role { font-size: 11px; color: #64748b; }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title { font-size: 18px; font-weight: 700; color: var(--text); }
        .topbar-subtitle { font-size: 13px; color: var(--text-muted); }

        .main-content { padding: 24px; flex: 1; }

        /* Cards */
        .card {
            border: none !important;
            border-radius: 16px !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07), 0 1px 2px rgba(0,0,0,0.05) !important;
        }

        .card-header {
            background: white !important;
            border-bottom: 1px solid var(--border) !important;
            border-radius: 16px 16px 0 0 !important;
            padding: 16px 20px !important;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            right: -20px; top: -20px;
            width: 100px; height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }

        .stat-card .stat-icon {
            width: 48px; height: 48px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .stat-card .stat-value { font-size: 24px; font-weight: 800; }
        .stat-card .stat-label { font-size: 13px; opacity: 0.85; }

        .stat-primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
        .stat-success { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-info    { background: linear-gradient(135deg, #06b6d4, #0284c7); }
        .stat-danger  { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .stat-dark    { background: linear-gradient(135deg, #475569, #334155); }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
            border: none !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99,102,241,0.35) !important;
        }

        .btn { border-radius: 10px !important; font-weight: 500 !important; transition: all 0.2s !important; }
        .btn:hover { transform: translateY(-1px); }

        /* Table */
        .table th {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            background: #f8fafc;
            border-color: var(--border);
        }

        .table td { border-color: var(--border); vertical-align: middle; font-size: 14px; }
        .table tbody tr:hover { background: #f8fafc; }

        /* Badge */
        .badge { border-radius: 6px !important; font-weight: 600 !important; font-size: 11px !important; }

        /* Form */
        .form-control, .form-select {
            border-radius: 10px !important;
            border: 1.5px solid var(--border) !important;
            font-size: 14px !important;
            padding: 10px 14px !important;
            transition: all 0.2s !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12) !important;
        }

        .form-label { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }

        /* Alert */
        .alert { border: none !important; border-radius: 12px !important; font-size: 14px !important; }

        /* Pagination */
        .page-link { border-radius: 8px !important; margin: 0 2px; border: none !important; color: var(--primary) !important; }
        .page-item.active .page-link { background: var(--primary) !important; color: white !important; }

        /* Responsive Sidebar */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed; inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.show { display: block; }
        }

        /* Logout confirm overlay */
        .logout-form { display: inline; }

        /* Custom scrollbar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

        /* Toasts / alerts */
        .alert-floating {
            position: fixed;
            top: 24px; right: 24px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { transform: translateX(120%); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-droplet-fill"></i>
        </div>
        <div class="sidebar-brand-text">
            <div class="name">Laundry Pro</div>
            <div class="sub">Sistem Informasi Laundry</div>
        </div>
    </a>

    <nav class="sidebar-nav">

        <!-- Menu Utama -->
        <div class="nav-section-label">Menu Utama</div>

        <a href="{{ route('dashboard') }}" class="nav-item-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
        <!-- Transaksi -->
        <div class="nav-section-label">Transaksi</div>

        <a href="{{ route('transaksis.create') }}" class="nav-item-link {{ request()->routeIs('transaksis.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Transaksi Baru</span>
        </a>

        <a href="{{ route('transaksis.index') }}" class="nav-item-link {{ request()->routeIs('transaksis.index') || request()->routeIs('transaksis.show') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Daftar Transaksi</span>
        </a>

        <a href="{{ route('transaksis.pengambilan') }}" class="nav-item-link {{ request()->routeIs('transaksis.pengambilan') ? 'active' : '' }}">
            <i class="bi bi-bag-check-fill"></i>
            <span>Pengambilan</span>
        </a>

        <!-- Master Data -->
        <div class="nav-section-label">Master Data</div>

        <a href="{{ route('customers.index') }}" class="nav-item-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Customer</span>
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <a href="{{ route('jenis-services.index') }}" class="nav-item-link {{ request()->routeIs('jenis-services.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i>
            <span>Jenis Service</span>
        </a>

        <!-- Manajemen -->
        <div class="nav-section-label">Manajemen</div>

        <a href="{{ route('users.index') }}" class="nav-item-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>Manajemen User</span>
        </a>
        @endif

        @if(auth()->user()->isPimpinan() || auth()->user()->isAdmin())
        <!-- Laporan -->
        <div class="nav-section-label">Laporan</div>

        <a href="{{ route('laporan.index') }}" class="nav-item-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Laporan Penjualan</span>
        </a>
        @endif

    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info flex-1">
                <div class="user-name">{{ Str::limit(auth()->user()->name, 18) }}</div>
                <div class="user-role">{{ auth()->user()->role_label }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-sm" style="background:rgba(255,255,255,0.05); color:#94a3b8; border-radius:8px!important;" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Topbar -->
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" style="background:#f1f5f9;" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                <div class="topbar-subtitle">@yield('page-subtitle', 'Selamat datang di Laundry Pro')</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" style="background:#f1f5f9; color:#64748b; padding:8px 12px; font-size:12px; border-radius:10px!important;">
                <i class="bi bi-calendar2 me-1"></i>
                {{ now()->isoFormat('D MMMM Y') }}
            </span>
        </div>
    </header>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-floating d-flex align-items-center gap-2" role="alert" id="flashAlert">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-floating d-flex align-items-center gap-2" role="alert" id="flashAlert">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ session('error') }}
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Page Content -->
    <main class="main-content">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}
// Auto-dismiss flash alerts
setTimeout(() => {
    const el = document.getElementById('flashAlert');
    if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.5s'; setTimeout(() => el.remove(), 500); }
}, 4000);
</script>
@stack('scripts')
</body>
</html>
