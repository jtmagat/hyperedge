<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title') | HyperEdge</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --navy: #0a0f1e; --navy2: #080d1a; --sidebar-w: 240px;
            --blue: #1e5bdb; --blue-glow: #2e7fff; --blue-accent: #4d9fff;
            --white: #fff; --muted: rgba(255,255,255,0.5);
            --border: rgba(255,255,255,0.08); --card: rgba(13,21,40,0.8);
            --success: #22c55e; --danger: #ef4444; --warning: #f59e0b;
        }
        body { background: var(--navy); color: var(--white); font-family: 'DM Sans', sans-serif; display: flex; min-height: 100vh; }
        .sidebar {
            width: var(--sidebar-w); background: var(--navy2);
            border-right: 0.5px solid var(--border);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 50;
        }
        .sidebar-logo {
            padding: 22px 18px; display: flex; align-items: center; gap: 10px;
            font-family: 'Syne', sans-serif; font-weight: 800; font-size: 16px;
            border-bottom: 0.5px solid var(--border); text-decoration: none; color: white;
        }
        .logo-box {
            width: 30px; height: 30px; border-radius: 7px;
            background: linear-gradient(135deg, #0c3380, var(--blue));
            display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;
        }
        .admin-badge {
            font-size: 10px; background: rgba(239,68,68,0.15); color: #fca5a5;
            border: 0.5px solid rgba(239,68,68,0.2); padding: 2px 8px; border-radius: 4px;
            margin-left: auto;
        }
        .sidebar-nav { flex: 1; padding: 12px 10px; }
        .nav-label { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.25); letter-spacing: 1.5px; text-transform: uppercase; padding: 0 8px; margin: 14px 0 5px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 7px; margin-bottom: 2px;
            color: var(--muted); font-size: 13px; text-decoration: none; transition: all 0.2s;
        }
        .nav-item:hover, .nav-item.active { background: rgba(46,127,255,0.1); color: white; }
        .nav-item.active { border-left: 2px solid var(--blue-glow); padding-left: 10px; }
        .sidebar-footer { padding: 14px 10px; border-top: 0.5px solid var(--border); }
        .user-chip { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; background: rgba(255,255,255,0.03); }
        .avatar { width: 30px; height: 30px; border-radius: 50%; background: #c0392b; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0; }
        .user-name { font-size: 13px; font-weight: 500; }
        .user-role { font-size: 11px; color: #fca5a5; }
        .logout-btn {
            display: flex; align-items: center; gap: 8px; margin-top: 6px;
            padding: 8px 12px; border-radius: 7px; color: rgba(239,68,68,0.6);
            font-size: 13px; cursor: pointer; background: none; border: none;
            width: 100%; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.06); color: #ef4444; }
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
        .topbar {
            padding: 14px 28px; border-bottom: 0.5px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(8,13,26,0.9); backdrop-filter: blur(10px);
            position: sticky; top: 0; z-index: 40;
        }
        .topbar-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 700; }
        .page-content { padding: 28px; flex: 1; }
        .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 22px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .stat-num { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; color: var(--blue-accent); }
        .stat-label { font-size: 12px; color: var(--muted); margin-top: 3px; }
        .alert { padding: 11px 14px; border-radius: 9px; font-size: 13px; margin-bottom: 18px; }
        .alert-success { background: rgba(34,197,94,0.1); border: 0.5px solid rgba(34,197,94,0.3); color: #86efac; }
        .alert-error { background: rgba(239,68,68,0.1); border: 0.5px solid rgba(239,68,68,0.3); color: #fca5a5; }
        .btn { padding: 8px 18px; border-radius: 7px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; font-family: 'DM Sans', sans-serif; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary { background: var(--blue); color: white; }
        .btn-primary:hover { background: var(--blue-glow); }
        .btn-success { background: rgba(34,197,94,0.15); color: #86efac; border: 0.5px solid rgba(34,197,94,0.2); }
        .btn-success:hover { background: rgba(34,197,94,0.25); }
        .btn-danger { background: rgba(239,68,68,0.1); color: #fca5a5; border: 0.5px solid rgba(239,68,68,0.2); }
        .btn-danger:hover { background: rgba(239,68,68,0.2); }
        .btn-ghost { background: rgba(255,255,255,0.04); color: var(--muted); border: 0.5px solid var(--border); }
        .btn-ghost:hover { background: rgba(255,255,255,0.08); color: white; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; padding: 10px 14px; font-size: 11px; font-weight: 600; color: var(--muted); letter-spacing: 0.5px; text-transform: uppercase; border-bottom: 0.5px solid var(--border); }
        td { padding: 12px 14px; border-bottom: 0.5px solid rgba(255,255,255,0.04); color: rgba(255,255,255,0.85); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        .badge { padding: 3px 10px; border-radius: 4px; font-size: 11px; font-weight: 600; }
        .badge-active { background: rgba(34,197,94,0.15); color: #86efac; }
        .badge-inactive { background: rgba(239,68,68,0.1); color: #fca5a5; }
        .badge-pending { background: rgba(245,158,11,0.15); color: #fcd34d; }
        .badge-approved { background: rgba(34,197,94,0.15); color: #86efac; }
        .form-group { margin-bottom: 14px; }
        .form-label { font-size: 12px; font-weight: 500; color: var(--muted); margin-bottom: 6px; display: block; }
        .form-input, .form-select {
            width: 100%; background: rgba(255,255,255,0.05); border: 0.5px solid rgba(255,255,255,0.12);
            border-radius: 8px; padding: 10px 14px; color: white; font-size: 13px; outline: none;
            transition: border-color 0.2s; font-family: 'DM Sans', sans-serif; appearance: none;
        }
        .form-input:focus, .form-select:focus { border-color: var(--blue-glow); }
        .form-input::placeholder { color: rgba(255,255,255,0.2); }
        .form-select option { background: #0d1528; }
        .btn-full { width: 100%; padding: 11px; background: var(--blue); color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif; }
        .btn-full:hover { background: var(--blue-glow); }
        .section-title { font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 700; margin-bottom: 14px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
    </style>
</head>
<body>
<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
        <div class="logo-box">HE</div>
        HyperEdge
        <span class="admin-badge">ADMIN</span>
    </a>
    <nav class="sidebar-nav">
        <div class="nav-label">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">⊞ Dashboard</a>
        <div class="nav-label">Manage</div>
        <a href="{{ route('admin.teachers.index') }}" class="nav-item {{ request()->routeIs('admin.teachers*') ? 'active' : '' }}">👤 Teachers</a>
        <a href="{{ route('admin.vouchers.index') }}" class="nav-item {{ request()->routeIs('admin.vouchers*') ? 'active' : '' }}">🎟 Vouchers</a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->full_name }}</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">⬡ Sign out</button>
        </form>
    </div>
</aside>
<main class="main">
    <div class="topbar">
        <div class="topbar-title">@yield('title')</div>
        <div style="font-size:12px;color:var(--muted);">{{ now()->format('D, M j Y') }}</div>
    </div>
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </div>
</main>
@yield('scripts')
</body>
</html>
