<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin · @yield('title', 'SugarSense')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #f5f4f2; --surface: #fff; --border: #e8e5e0; --text: #1a1814;
            --text2: #6b6560; --text3: #a09a93; --accent: #e8886a; --radius: 12px;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

        .sidebar {
            width: 220px; background: var(--text); flex-shrink: 0;
            display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0;
        }
        .sidebar-brand {
            padding: 24px 20px 20px; font-size: 16px; font-weight: 600; color: #fff;
            display: flex; align-items: center; gap: 8px; border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand-dot { width: 8px; height: 8px; background: var(--accent); border-radius: 50%; }
        .sidebar-label { padding: 16px 20px 8px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.8px; color: rgba(255,255,255,0.35); font-weight: 600; }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px; padding: 10px 20px;
            color: rgba(255,255,255,0.6); text-decoration: none; font-size: 14px; transition: all 0.15s; border-radius: 0;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.07); color: #fff; }
        .sidebar-link.active { background: rgba(232,136,106,0.15); color: var(--accent); }
        .sidebar-link i { width: 16px; font-size: 13px; }

        .sidebar-bottom { margin-top: auto; padding: 16px; border-top: 1px solid rgba(255,255,255,0.08); }

        .admin-main { margin-left: 220px; flex: 1; padding: 32px; }

        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; }
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 99px; font-size: 12px; font-weight: 500; }
        .badge-green { background: #edf7f2; color: #3a8a60; }
        .badge-yellow { background: #fdf7e8; color: #a07a20; }
        .badge-red { background: #fdf0f0; color: #b85555; }
        table { width: 100%; border-collapse: collapse; }
        th { font-size: 11px; font-weight: 600; color: var(--text3); text-transform: uppercase; letter-spacing: 0.5px; padding: 10px 16px; text-align: left; border-bottom: 1px solid var(--border); }
        td { padding: 14px 16px; font-size: 14px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #faf9f7; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: all 0.15s; }
        .btn-primary { background: var(--text); color: #fff; }
        .btn-primary:hover { background: #2d2a27; }
        .btn-ghost { background: transparent; color: var(--text); border: 1.5px solid var(--border); }
        .btn-ghost:hover { background: var(--bg); }
        .btn-danger { background: #fdf0f0; color: #b85555; }
        .btn-danger:hover { background: #fce0e0; }
        .input { width: 100%; padding: 9px 12px; border: 1.5px solid #ddd9d3; border-radius: 8px; font-family: inherit; font-size: 14px; outline: none; transition: border-color 0.18s; }
        .input:focus { border-color: var(--accent); }
        .label { display: block; font-size: 12px; font-weight: 500; color: var(--text2); margin-bottom: 5px; }
        .page-title { font-size: 22px; font-weight: 600; margin-bottom: 24px; }
        .stat-num { font-size: 28px; font-weight: 700; }
        .stat-lbl { font-size: 12px; color: var(--text3); margin-top: 4px; }
    </style>
    @yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-dot"></div>
            SugarSense
            <span style="font-size: 10px; background: rgba(232,136,106,0.2); color: var(--accent); padding: 2px 6px; border-radius: 4px; margin-left: auto;">Admin</span>
        </div>
        <div class="sidebar-label">Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-regular fa-chart-bar"></i> Dashboard
        </a>
        <a href="{{ route('admin.snacks.index') }}" class="sidebar-link {{ request()->routeIs('admin.snacks.*') ? 'active' : '' }}">
            <i class="fa-regular fa-cookie"></i> Manajemen Snack
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa-regular fa-user-shield"></i> Manajemen Admin
        </a>
        <div class="sidebar-bottom">
            <a href="{{ route('dashboard') }}" class="sidebar-link">
                <i class="fa-regular fa-arrow-left"></i> Kembali ke app
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full" style="background:none;border:none;cursor:pointer;width:100%;text-align:left;color:rgba(255,255,255,0.4);">
                    <i class="fa-regular fa-arrow-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </aside>
    <main class="admin-main">
        @if(session('success'))
            <div style="background: #edf7f2; border: 1px solid #c1e4d0; color: #2d6b48; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                ✅ {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
