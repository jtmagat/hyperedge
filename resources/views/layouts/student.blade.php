<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — HyperEdge Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --navy: #0a0f1e; --navy2: #0d1528; --sidebar-w: 260px;
            --blue: #1e5bdb; --blue-glow: #2e7fff; --blue-accent: #4d9fff;
            --white: #fff; --muted: rgba(255,255,255,0.55);
            --border: rgba(255,255,255,0.1); --card: rgba(13,21,40,0.8);
            --success: #22c55e; --danger: #ef4444;
        }
        body { background: var(--navy); color: var(--white); font-family: 'DM Sans', sans-serif; display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w); background: var(--navy2);
            border-right: 0.5px solid var(--border);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 50;
        }
        .sidebar-logo {
            padding: 24px 20px; display: flex; align-items: center; gap: 10px;
            font-family: 'Syne', sans-serif; font-weight: 800; font-size: 17px;
            border-bottom: 0.5px solid var(--border);
            text-decoration: none; color: white;
        }
        .logo-box {
            width: 32px; height: 32px; border-radius: 7px;
            background: linear-gradient(135deg, #0c3380, var(--blue));
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 800;
        }
        .sidebar-nav { flex: 1; padding: 16px 12px; }
        .nav-label { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.3); letter-spacing: 1.5px; text-transform: uppercase; padding: 0 8px; margin: 16px 0 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px; margin-bottom: 2px;
            color: var(--muted); font-size: 14px; text-decoration: none;
            transition: all 0.2s;
        }
        .nav-item:hover, .nav-item.active { background: rgba(46,127,255,0.1); color: white; }
        .nav-item.active { border-left: 2px solid var(--blue-glow); padding-left: 10px; }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px 12px; border-top: 0.5px solid var(--border);
        }
        .user-chip {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px;
            background: rgba(255,255,255,0.04);
        }
        .avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--blue); display: flex; align-items: center;
            justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 500; }
        .user-role { font-size: 11px; color: var(--muted); }
        .logout-btn {
            display: flex; align-items: center; gap: 8px;
            margin-top: 8px; padding: 8px 12px; border-radius: 8px;
            color: rgba(239,68,68,0.7); font-size: 13px; cursor: pointer;
            background: none; border: none; width: 100%; transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.08); color: #ef4444; }

        /* MAIN */
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            padding: 16px 32px; border-bottom: 0.5px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(10,15,30,0.8); backdrop-filter: blur(10px);
            position: sticky; top: 0; z-index: 40;
        }
        .topbar-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; }
        .page-content { padding: 32px; flex: 1; }

        /* CARDS */
        .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 24px; }
        .card-sm { padding: 16px 20px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .stat-num { font-family: 'Syne', sans-serif; font-size: 30px; font-weight: 800; color: var(--blue-accent); }
        .stat-label { font-size: 13px; color: var(--muted); margin-top: 4px; }

        /* ALERTS */
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }
        .alert-success { background: rgba(34,197,94,0.1); border: 0.5px solid rgba(34,197,94,0.3); color: #86efac; }
        .alert-error { background: rgba(239,68,68,0.1); border: 0.5px solid rgba(239,68,68,0.3); color: #fca5a5; }

        /* MODULE CARD */
        .module-card {
            background: var(--card); border: 0.5px solid var(--border);
            border-radius: 14px; padding: 20px 24px;
            display: flex; align-items: center; gap: 16px;
            margin-bottom: 12px; transition: all 0.2s; position: relative;
        }
        .module-card.unlocked:hover { border-color: rgba(46,127,255,0.4); transform: translateY(-1px); }
        .module-card.locked { opacity: 0.5; }
        .module-num {
            width: 44px; height: 44px; border-radius: 10px;
            background: rgba(30,91,219,0.2); border: 0.5px solid rgba(46,127,255,0.3);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 800;
            color: var(--blue-accent); flex-shrink: 0;
        }
        .module-card.completed .module-num { background: rgba(34,197,94,0.15); border-color: rgba(34,197,94,0.3); color: var(--success); }
        .module-info { flex: 1; }
        .module-title { font-weight: 600; font-size: 15px; margin-bottom: 4px; }
        .module-meta { font-size: 12px; color: var(--muted); }
        .module-badge {
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-locked { background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.3); }
        .badge-unlocked { background: rgba(46,127,255,0.15); color: var(--blue-accent); }
        .badge-completed { background: rgba(34,197,94,0.15); color: var(--success); }

        /* BUTTONS */
        .btn { padding: 9px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; border: none; font-family: 'DM Sans', sans-serif; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary { background: var(--blue); color: white; }
        .btn-primary:hover { background: var(--blue-glow); }
        .btn-ghost { background: rgba(255,255,255,0.05); color: var(--muted); border: 0.5px solid var(--border); }
        .btn-ghost:hover { background: rgba(255,255,255,0.08); color: white; }
        .btn-danger { background: rgba(239,68,68,0.1); color: #fca5a5; border: 0.5px solid rgba(239,68,68,0.2); }
        .btn-danger:hover { background: rgba(239,68,68,0.2); }
        .btn-sm { padding: 6px 14px; font-size: 13px; }

        @yield('extra-styles')
    </style>
</head>
<body>

<aside class="sidebar">
    <a href="{{ route('student.dashboard') }}" class="sidebar-logo">
        <div class="logo-box">HE</div>
        HyperEdge
    </a>
    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a href="{{ route('student.dashboard') }}" class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">⊞</span> Dashboard
        </a>
        <div class="nav-label">Modules</div>
        @foreach(\App\Models\Module::where('is_active', true)->orderBy('order')->get() as $mod)
        <a href="{{ route('student.module.show', $mod->id) }}" class="nav-item {{ request()->is('student/module/'.$mod->id) ? 'active' : '' }}">
            <span class="nav-icon">{{ $mod->order }}</span> {{ $mod->title }}
        </a>
        @endforeach
    </nav>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->full_name }}</div>
                <div class="user-role">Student</div>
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
        <div style="font-size:13px;color:var(--muted);">{{ now()->format('l, F j') }}</div>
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
