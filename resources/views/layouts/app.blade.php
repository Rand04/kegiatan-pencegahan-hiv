<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Kegiatan Pencegahan HIV')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:       #1a56db;
            --primary-dark:  #1e429f;
            --primary-light: #ebf0ff;
            --accent:        #0ea5e9;
            --sidebar-w:     260px;
            --sidebar-bg:    #0f2167;
            --sidebar-text:  #c7d7f9;
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active:#1a56db;
            --topbar-h:      64px;
            --bg:            #f0f4ff;
            --card:          #ffffff;
            --text:          #1e293b;
            --text-muted:    #64748b;
            --border:        #e2e8f0;
            --shadow:        0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md:     0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.05);
            --radius:        12px;
            --transition:    0.25s cubic-bezier(0.4,0,0.2,1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 100;
            transition: width var(--transition), transform var(--transition);
            overflow: hidden;
        }

        #sidebar.collapsed {
            width: 68px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 18px;
            height: var(--topbar-h);
            border-bottom: 1px solid rgba(255,255,255,0.07);
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 18px; color: white;
        }

        .brand-text {
            font-size: 13px;
            font-weight: 700;
            color: white;
            line-height: 1.3;
            transition: opacity var(--transition);
        }

        #sidebar.collapsed .brand-text,
        #sidebar.collapsed .nav-label,
        #sidebar.collapsed .section-title,
        #sidebar.collapsed .user-info {
            opacity: 0;
            pointer-events: none;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 10px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .section-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.3);
            text-transform: uppercase;
            padding: 12px 10px 6px;
            white-space: nowrap;
            transition: opacity var(--transition);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            white-space: nowrap;
            transition: background var(--transition), color var(--transition);
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        .nav-item.active {
            background: var(--sidebar-active);
            color: white;
            box-shadow: 0 2px 8px rgba(26,86,219,0.4);
        }

        .nav-item i {
            font-size: 18px;
            flex-shrink: 0;
            width: 20px;
            text-align: center;
        }

        .nav-label {
            transition: opacity var(--transition);
        }

        /* Sidebar Footer — User Info */
        .sidebar-footer {
            padding: 12px 10px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            background: rgba(255,255,255,0.05);
            overflow: hidden;
        }

        .user-avatar {
            width: 34px; height: 34px;
            background: var(--primary);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 14px;
            flex-shrink: 0;
        }

        .user-info {
            transition: opacity var(--transition);
            overflow: hidden;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 11px;
            color: rgba(255,255,255,0.45);
            text-transform: capitalize;
        }

        /* ── MAIN AREA ── */
        #main {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left var(--transition);
        }

        #main.expanded {
            margin-left: 68px;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: var(--topbar-h);
            background: var(--card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow);
        }

        #toggle-btn {
            width: 36px; height: 36px;
            border: none;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 8px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            transition: background var(--transition);
        }

        #toggle-btn:hover { background: #dce8ff; }

        .topbar-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            flex: 1;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #fee2e2;
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background var(--transition);
            font-family: inherit;
        }

        .btn-logout:hover { background: #fecaca; }

        /* ── CONTENT ── */
        .content {
            flex: 1;
            padding: 28px 28px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
        }

        .page-header p {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ── CARD ── */
        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            padding: 24px;
            margin-bottom: 20px;
        }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow);
        }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .stat-icon.blue   { background: #ebf0ff; color: var(--primary); }
        .stat-icon.green  { background: #dcfce7; color: #16a34a; }
        .stat-icon.orange { background: #fff7ed; color: #ea580c; }
        .stat-icon.red    { background: #fee2e2; color: #dc2626; }

        .stat-info h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text);
            line-height: 1;
        }

        .stat-info p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ── TABLE ── */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead th {
            padding: 12px 16px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 600;
            text-align: left;
            white-space: nowrap;
        }

        thead th:first-child { border-radius: 8px 0 0 8px; }
        thead th:last-child  { border-radius: 0 8px 8px 0; }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background var(--transition);
        }

        tbody tr:hover { background: #f8faff; }

        tbody td {
            padding: 12px 16px;
            color: var(--text);
            vertical-align: middle;
        }

        /* ── BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .badge-blue   { background: #ebf0ff; color: var(--primary); }
        .badge-green  { background: #dcfce7; color: #16a34a; }
        .badge-orange { background: #fff7ed; color: #ea580c; }
        .badge-red { background: #fee2e2; color: #dc2626; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-family: inherit;
            transition: all var(--transition);
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }
        .btn-primary:hover { background: var(--primary-dark); }

        .btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }
        .btn-danger:hover { background: #fecaca; }

        .btn-secondary {
            background: var(--border);
            color: var(--text-muted);
        }
        .btn-secondary:hover { background: #cbd5e1; }

        /* ── FORM ── */
        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: white;
            transition: border-color var(--transition), box-shadow var(--transition);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
        }

        select.form-control { cursor: pointer; }

        /* ── ALERT ── */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success { background: #dcfce7; color: #15803d; }
        .alert-danger  { background: #fee2e2; color: #dc2626; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside id="sidebar">
    {{-- Brand --}}
    <a href="#" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
        <div class="brand-text">Sistem Pencegahan HIV<br>Puskesmas</div>
    </a>

    {{-- Nav --}}
    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="section-title">Menu Admin</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span class="nav-label">Manajemen User</span>
            </a>
            <a href="{{ route('admin.wilayah.index') }}" class="nav-item {{ request()->routeIs('admin.wilayah.*') ? 'active' : '' }}">
                <i class="bi bi-map-fill"></i>
                <span class="nav-label">Data Wilayah</span>
            </a>
            <a href="{{ route('admin.kegiatan.index') }}" class="nav-item {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-pulse-fill"></i>
                <span class="nav-label">Data Kegiatan</span>
            </a>
            <a href="{{ route('admin.peta') }}" class="nav-item {{ request()->routeIs('admin.peta') ? 'active' : '' }}">
                <i class="bi bi-geo-alt-fill"></i>
                <span class="nav-label">Peta Wilayah</span>
            </a>
            <a href="{{ route('admin.laporan') }}" class="nav-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                <span class="nav-label">Laporan</span>
            </a>
                <a href="{{ route('admin.saw') }}" class="nav-item {{ request()->routeIs('admin.saw') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-steps"></i>
                <span class="nav-label">Evaluasi Kegiatan</span>
            </a>
            <div class="section-title">Pengaturan Penilaian</div>
            <a href="{{ route('admin.kriteria.index') }}" class="nav-item {{ request()->routeIs('admin.kriteria.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i>
                <span class="nav-label">Aspek Penilaian</span>
            </a>
            <a href="{{ route('admin.bobot.index') }}" class="nav-item {{ request()->routeIs('admin.bobot.*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i>
                <span class="nav-label">Bobot Penilaian</span>
            </a>

        @elseif(auth()->user()->isPetugas())
             <div class="section-title">Menu Petugas</div>
            <a href="{{ route('petugas.dashboard') }}" class="nav-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="{{ route('petugas.pelaksanaan.index') }}" class="nav-item {{ request()->routeIs('petugas.pelaksanaan.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-check-fill"></i>
                <span class="nav-label">Data Pelaksanaan</span>
            </a>

        @elseif(auth()->user()->isKepala())
            <div class="section-title">Menu Kepala</div>
            <a href="{{ route('kepala.dashboard') }}" class="nav-item {{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="{{ route('kepala.peta') }}" class="nav-item {{ request()->routeIs('kepala.peta') ? 'active' : '' }}">
                <i class="bi bi-geo-alt-fill"></i>
                <span class="nav-label">Peta Wilayah</span>
            </a>
            <a href="{{ route('kepala.laporan') }}" class="nav-item {{ request()->routeIs('kepala.laporan') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                <span class="nav-label">Laporan</span>
            </a>
                <a href="{{ route('kepala.saw') }}" class="nav-item {{ request()->routeIs('kepala.saw') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-steps"></i>
                <span class="nav-label">Evaluasi Kegiatan</span>
            </a>
        @endif  
    </nav>

    {{-- User Footer --}}
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</aside>

{{-- MAIN --}}
<div id="main">
    {{-- TOPBAR --}}
    <header class="topbar">
        <button id="toggle-btn" title="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </header>

    {{-- CONTENT --}}
    <main class="content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                <ul style="margin:0; padding-left:16px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const main    = document.getElementById('main');
    const btn     = document.getElementById('toggle-btn');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        main.classList.toggle('expanded');
    });
</script>

@stack('scripts')

</body>
</html>