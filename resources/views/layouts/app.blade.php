<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriPower - Electric Power Distribution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-attachment: fixed;
        }
        [data-bs-theme="light"] body {
            background: linear-gradient(135deg, #e0f7fa, #b2ebf2, #e8f5e9);
            background-attachment: fixed;
        }
        .sidebar {
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            background: rgba(15, 32, 39, 0.92);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255,255,255,0.08);
        }
        [data-bs-theme="light"] .sidebar {
            background: rgba(26, 60, 94, 0.93);
        }
        .sidebar a {
            color: #b0c4d8;
            text-decoration: none;
            display: block;
            padding: 11px 20px;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(46, 109, 164, 0.35);
            color: #fff;
            border-left-color: #4fc3f7;
        }
        .sidebar .brand {
            color: #4fc3f7;
            font-size: 1.2rem;
            font-weight: bold;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            letter-spacing: 1px;
        }
        .main-content {
            padding: 30px;
        }
        .stat-card {
            border-left: 4px solid;
            border-radius: 12px;
            backdrop-filter: blur(8px);
            background: rgba(255,255,255,0.08) !important;
            box-shadow: 0 4px 24px rgba(0,0,0,0.18);
            transition: transform 0.2s;
        }
        [data-bs-theme="light"] .stat-card {
            background: rgba(255,255,255,0.75) !important;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .card {
            border-radius: 12px;
            backdrop-filter: blur(8px);
            background: rgba(255,255,255,0.07) !important;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 4px 24px rgba(0,0,0,0.15);
        }
        [data-bs-theme="light"] .card {
            background: rgba(255,255,255,0.8) !important;
            border: 1px solid rgba(0,0,0,0.08);
        }
        .table { --bs-table-bg: transparent; }
        #themeToggle { cursor: pointer; }
        .sidebar-footer {
            position: sticky;
            bottom: 0;
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(15,32,39,0.95);
        }
        [data-bs-theme="light"] .sidebar-footer {
            background: rgba(26,60,94,0.95);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-0 d-flex flex-column">
            <div class="brand"><i class="bi bi-lightning-charge-fill"></i> AgriPower</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('power.index') }}" class="{{ request()->routeIs('power.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i> Power Zones
            </a>
            <a href="{{ route('farmers.index') }}" class="{{ request()->routeIs('farmers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Farmers
            </a>
            <a href="{{ route('connections.index') }}" class="{{ request()->routeIs('connections.*') ? 'active' : '' }}">
                <i class="bi bi-plug"></i> Connections
            </a>
            <a href="{{ route('bills.index') }}" class="{{ request()->routeIs('bills.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Bills
            </a>
            <div class="mt-auto sidebar-footer">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-white-50 small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    <span id="themeToggle" title="Toggle theme" class="text-white-50">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="col-md-10 main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const html = document.documentElement;
    const icon = document.getElementById('themeIcon');
    const saved = localStorage.getItem('theme') || 'dark';
    html.setAttribute('data-bs-theme', saved);
    icon.className = saved === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';

    document.getElementById('themeToggle').addEventListener('click', () => {
        const current = html.getAttribute('data-bs-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
        icon.className = next === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
    });
</script>
</body>
</html>
