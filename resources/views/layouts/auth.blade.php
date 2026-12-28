<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SugarSense')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #faf9f7;
            --surface: #ffffff;
            --border: #ece9e4;
            --border2: #ddd9d3;
            --text: #1a1814;
            --text2: #6b6560;
            --text3: #a09a93;
            --accent: #e8886a;
            --accent-light: #fdf0eb;
            --radius: 16px;
            --radius-sm: 10px;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .auth-wrap {
            width: 100%;
            max-width: 420px;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 40px;
            text-decoration: none;
            color: var(--text);
        }

        .auth-brand-dot {
            width: 10px; height: 10px;
            background: #e8886a;
            border-radius: 50%;
        }

        .auth-brand-name {
            font-size: 18px;
            font-weight: 600;
        }

        .auth-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 36px;
        }

        .auth-title {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.3px;
            margin-bottom: 4px;
        }

        .auth-sub {
            color: var(--text2);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text2);
            margin-bottom: 6px;
        }

        .input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border2);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: var(--surface);
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }
        .input:focus {
            border-color: #e8886a;
            box-shadow: 0 0 0 3px rgba(232,136,106,0.12);
        }
        .input::placeholder { color: var(--text3); }

        .input-error { border-color: #e87a7a !important; }

        .error-msg {
            color: #c45555;
            font-size: 12px;
            margin-top: 4px;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: var(--text);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.18s;
            margin-top: 4px;
        }
        .btn-primary:hover { background: #2d2a27; transform: translateY(-1px); }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: var(--text2);
        }

        .auth-footer a {
            color: #e8886a;
            text-decoration: none;
            font-weight: 500;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: var(--text3);
            font-size: 12px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .alert-error {
            background: #fdf0f0;
            border: 1px solid #f0c0c0;
            border-radius: 10px;
            padding: 12px 16px;
            color: #8b3a3a;
            font-size: 13px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>
    <div class="auth-wrap">
        <a href="/" class="auth-brand">
            <div class="auth-brand-dot"></div>
            <span class="auth-brand-name">SugarSense</span>
        </a>
        @yield('content')
    </div>
</body>
</html>
