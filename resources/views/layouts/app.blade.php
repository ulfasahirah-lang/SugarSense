<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SugarSense') · SugarSense</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=DM+Mono:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #faf9f7;
            --surface: #ffffff;
            --surface2: #f5f3f0;
            --border: #ece9e4;
            --border2: #ddd9d3;
            --text: #1a1814;
            --text2: #6b6560;
            --text3: #a09a93;
            --accent: #e8886a;
            --accent-light: #fdf0eb;
            --accent2: #7ec8a0;
            --accent2-light: #edf7f2;
            --accent3: #7bafd4;
            --accent3-light: #eef5fb;
            --warn: #f2c46a;
            --warn-light: #fdf7e8;
            --danger: #e87a7a;
            --danger-light: #fdf0f0;
            --radius: 16px;
            --radius-sm: 10px;
            --radius-xs: 6px;
            --shadow: 0 2px 12px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 24px rgba(0,0,0,0.08);
            --nav-h: 68px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 15px;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* NAV */
        .nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--nav-h);
            background: rgba(250,249,247,0.88);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 8px;
            z-index: 100;
        }

        .nav-brand {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: auto;
        }

        .nav-brand-dot {
            width: 8px; height: 8px;
            background: var(--accent);
            border-radius: 50%;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--text2);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.18s;
        }

        .nav-link:hover { background: var(--surface2); color: var(--text); }
        .nav-link.active { background: var(--accent-light); color: var(--accent); }

        .nav-link i { font-size: 13px; }

        .nav-avatar {
            width: 36px; height: 36px;
            background: var(--surface2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: var(--text2);
            cursor: pointer;
            margin-left: 4px;
            position: relative;
            border: 1.5px solid var(--border);
        }

        .nav-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-md);
            min-width: 180px;
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .nav-dropdown.open { display: flex; }

        .nav-dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background 0.15s;
        }

        .nav-dropdown-item:hover { background: var(--surface2); }
        .nav-dropdown-item.danger { color: var(--danger); }

        .nav-sep { height: 1px; background: var(--border); }

        /* MAIN */
        .main {
            padding-top: var(--nav-h);
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .page-header {
            padding: 40px 0 20px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .page-sub {
            color: var(--text2);
            font-size: 14px;
            margin-top: 4px;
        }

        /* CARDS */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }

        .card-sm { padding: 16px; }
        .card-lg { padding: 32px; }

        /* GRID */
        .grid { display: grid; gap: 16px; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.18s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--text);
            color: #fff;
        }
        .btn-primary:hover { background: #2d2a27; transform: translateY(-1px); }

        .btn-accent {
            background: var(--accent);
            color: #fff;
        }
        .btn-accent:hover { background: #d97a5c; transform: translateY(-1px); }

        .btn-ghost {
            background: transparent;
            color: var(--text);
            border: 1.5px solid var(--border2);
        }
        .btn-ghost:hover { background: var(--surface2); }

        .btn-soft {
            background: var(--surface2);
            color: var(--text);
        }
        .btn-soft:hover { background: var(--border); }

        .btn-sm { padding: 7px 14px; font-size: 13px; border-radius: var(--radius-xs); }
        .btn-lg { padding: 14px 28px; font-size: 15px; }

        /* INPUTS */
        .input, .select, .textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border2);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: var(--surface);
            transition: border-color 0.18s, box-shadow 0.18s;
            outline: none;
        }

        .input:focus, .select:focus, .textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232,136,106,0.12);
        }

        .input::placeholder { color: var(--text3); }

        .label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text2);
            margin-bottom: 6px;
        }

        .form-group { display: flex; flex-direction: column; gap: 6px; }

        /* BADGE */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-green { background: var(--accent2-light); color: #3a8a60; }
        .badge-orange { background: var(--accent-light); color: #c4613a; }
        .badge-red { background: var(--danger-light); color: #b85555; }
        .badge-yellow { background: var(--warn-light); color: #a07a20; }
        .badge-blue { background: var(--accent3-light); color: #4a7fa8; }
        .badge-gray { background: var(--surface2); color: var(--text2); }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border: 1px solid transparent;
        }

        .alert-success { background: var(--accent2-light); border-color: #c1e4d0; color: #2d6b48; }
        .alert-warning { background: var(--warn-light); border-color: #f0d98a; color: #7a5a10; }
        .alert-danger  { background: var(--danger-light); border-color: #f0c0c0; color: #8b3a3a; }
        .alert-info    { background: var(--accent3-light); border-color: #b8d8f0; color: #2d5a7a; }

        /* PROGRESS */
        .progress-track {
            height: 8px;
            background: var(--surface2);
            border-radius: 99px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 99px;
            transition: width 0.6s cubic-bezier(0.16,1,0.3,1);
        }

        .progress-green { background: var(--accent2); }
        .progress-orange { background: var(--accent); }
        .progress-red { background: var(--danger); }

        /* STAT */
        .stat-label { font-size: 12px; color: var(--text3); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 28px; font-weight: 600; letter-spacing: -0.5px; line-height: 1.2; margin-top: 4px; }
        .stat-unit { font-size: 14px; color: var(--text2); font-weight: 400; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        th {
            font-size: 12px;
            font-weight: 600;
            color: var(--text3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid var(--border);
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--surface2); }

        /* DIVIDER */
        .divider { height: 1px; background: var(--border); margin: 24px 0; }

        /* TAGS */
        .tag {
            display: inline-flex; align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 500;
            background: var(--surface2);
            color: var(--text2);
        }

        /* UTILS */
        .flex { display: flex; }
        .flex-col { display: flex; flex-direction: column; }
        .items-center { align-items: center; }
        .items-start { align-items: flex-start; }
        .justify-between { justify-content: space-between; }
        .justify-end { justify-content: flex-end; }
        .gap-4 { gap: 4px; } .gap-8 { gap: 8px; } .gap-12 { gap: 12px; } .gap-16 { gap: 16px; } .gap-24 { gap: 24px; }
        .mt-4 { margin-top: 4px; } .mt-8 { margin-top: 8px; } .mt-16 { margin-top: 16px; } .mt-24 { margin-top: 24px; }
        .mb-8 { margin-bottom: 8px; } .mb-16 { margin-bottom: 16px; } .mb-24 { margin-bottom: 24px; }
        .text-sm { font-size: 13px; } .text-xs { font-size: 12px; }
        .text-muted { color: var(--text2); } .text-faint { color: var(--text3); }
        .text-accent { color: var(--accent); }
        .font-medium { font-weight: 500; } .font-semibold { font-weight: 600; }
        .w-full { width: 100%; }
        .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .mono { font-family: 'DM Mono', monospace; }

        /* TOAST */
        #toast-container {
            position: fixed;
            bottom: 24px; right: 24px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            background: var(--text);
            color: #fff;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideUp 0.3s ease;
            max-width: 320px;
        }

        .toast.success { background: var(--accent2); color: #fff; }
        .toast.error { background: var(--danger); color: #fff; }

        @keyframes slideUp {
            from { transform: translateY(12px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* MOBILE NAV */
        .mobile-nav {
            display: none;
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: rgba(250,249,247,0.95);
            backdrop-filter: blur(16px);
            border-top: 1px solid var(--border);
            padding: 8px 0 max(8px, env(safe-area-inset-bottom));
            z-index: 100;
            gap: 0;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            flex: 1;
            text-decoration: none;
            padding: 8px 4px;
            color: var(--text3);
            font-size: 10px;
            font-weight: 500;
            transition: color 0.15s;
        }

        .mobile-nav-item i { font-size: 18px; }
        .mobile-nav-item.active { color: var(--accent); }

        @media (max-width: 768px) {
            .nav-link { display: none; }
            .nav-avatar { display: none; }
            .mobile-nav { display: flex; }
            .main { padding-bottom: 72px; }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-3 { grid-template-columns: 1fr; }
            .grid-2 { grid-template-columns: 1fr; }
            .container { padding: 0 16px; }
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 99px; }
    </style>
    @yield('styles')
</head>
<body>

<nav class="nav">
    <a href="{{ route('dashboard') }}" class="nav-brand">
        <div class="nav-brand-dot"></div>
        SugarSense
    </a>
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-regular fa-chart-bar"></i> Dashboard
    </a>
    <a href="{{ route('logs.index') }}" class="nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}">
        <i class="fa-regular fa-clipboard-list"></i> Log
    </a>
    <a href="{{ route('snacks.index') }}" class="nav-link {{ request()->routeIs('snacks.*') ? 'active' : '' }}">
        <i class="fa-regular fa-cookie"></i> Snack
    </a>
    <a href="{{ route('logs.analytics') }}" class="nav-link {{ request()->routeIs('analytics') ? 'active' : '' }}">
        <i class="fa-regular fa-chart-line"></i> Analitik
    </a>

    <div class="nav-avatar" onclick="toggleDropdown()" id="avatar-btn">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        <div class="nav-dropdown" id="nav-dropdown">
            <div style="padding: 12px 16px; border-bottom: 1px solid var(--border);">
                <div class="font-medium" style="font-size: 14px;">{{ auth()->user()->name }}</div>
                <div class="text-faint text-xs mt-4">{{ auth()->user()->email }}</div>
            </div>
            <a href="{{ route('profile.edit') }}" class="nav-dropdown-item">
                <i class="fa-regular fa-user" style="width:16px;"></i> Profil saya
            </a>
            <div class="nav-sep"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-dropdown-item danger w-full" style="background: none; border: none; cursor: pointer; text-align: left;">
                    <i class="fa-regular fa-arrow-right-from-bracket" style="width:16px;"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<nav class="mobile-nav">
    <a href="{{ route('dashboard') }}" class="mobile-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-regular fa-chart-bar"></i> Home
    </a>
    <a href="{{ route('logs.index') }}" class="mobile-nav-item {{ request()->routeIs('logs.*') ? 'active' : '' }}">
        <i class="fa-regular fa-clipboard-list"></i> Log
    </a>
    <a href="{{ route('snacks.index') }}" class="mobile-nav-item {{ request()->routeIs('snacks.*') ? 'active' : '' }}">
        <i class="fa-regular fa-cookie"></i> Snack
    </a>
    <a href="{{ route('logs.analytics') }}" class="mobile-nav-item {{ request()->routeIs('analytics') ? 'active' : '' }}">
        <i class="fa-regular fa-chart-line"></i> Analitik
    </a>
    <a href="{{ route('profile.edit') }}" class="mobile-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <i class="fa-regular fa-user"></i> Profil
    </a>
</nav>

<main class="main">
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => showToast('{{ session('success') }}', 'success'));
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => showToast('{{ session('error') }}', 'error'));
        </script>
    @endif
    @yield('content')
</main>

<div id="toast-container"></div>

<script>
function toggleDropdown() {
    document.getElementById('nav-dropdown').classList.toggle('open');
}
document.addEventListener('click', (e) => {
    if (!document.getElementById('avatar-btn').contains(e.target)) {
        document.getElementById('nav-dropdown').classList.remove('open');
    }
});

function showToast(msg, type = '') {
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<i class="fa-regular fa-${type === 'success' ? 'circle-check' : type === 'error' ? 'circle-xmark' : 'bell'}"></i> ${msg}`;
    c.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = '0.3s'; setTimeout(() => t.remove(), 300); }, 3500);
}
</script>
@yield('scripts')
</body>
</html>
