<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HyperEdge Academy — @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --navy: #0a0f1e; --navy2: #0d1528; --blue: #1e5bdb;
            --blue-glow: #2e7fff; --blue-accent: #4d9fff;
            --white: #fff; --muted: rgba(255,255,255,0.55);
            --border: rgba(255,255,255,0.1); --card: rgba(13,21,40,0.92);
        }
        body {
            background: var(--navy); color: var(--white);
            font-family: 'DM Sans', sans-serif; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background-image:
                radial-gradient(ellipse 60% 50% at 70% 20%, rgba(30,91,219,0.18) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 10% 80%, rgba(46,127,255,0.1) 0%, transparent 60%);
        }
        .auth-wrap { width: 100%; max-width: 500px; padding: 24px; }
        .auth-card {
            background: var(--card); border: 0.5px solid var(--border);
            border-radius: 20px; padding: 48px 40px;
            backdrop-filter: blur(20px);
        }
        .logo {
            display: flex; align-items: center; gap: 10px;
            justify-content: center; margin-bottom: 32px;
            font-family: 'Syne', sans-serif; font-weight: 800; font-size: 20px;
            text-decoration: none; color: white;
        }
        .logo-box {
            width: 36px; height: 36px; border-radius: 8px;
            background: linear-gradient(135deg, #0c3380, #1e5bdb);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800;
        }
        .logo-accent { color: #4d9fff; }
        .auth-title { font-family: 'Syne', sans-serif; font-size: 26px; font-weight: 700; text-align: center; margin-bottom: 6px; }
        .auth-sub { text-align: center; color: var(--muted); font-size: 14px; margin-bottom: 28px; }
        .form-group { margin-bottom: 16px; }
        .form-label { font-size: 13px; font-weight: 500; color: var(--muted); margin-bottom: 7px; display: block; }
        .form-input, .form-select {
            width: 100%; background: rgba(255,255,255,0.06);
            border: 0.5px solid rgba(255,255,255,0.15); border-radius: 10px;
            padding: 12px 15px; color: white; font-size: 14px; outline: none;
            transition: border-color 0.2s; font-family: 'DM Sans', sans-serif;
            appearance: none;
        }
        .form-input:focus, .form-select:focus { border-color: var(--blue-glow); background: rgba(46,127,255,0.06); }
        .form-input::placeholder { color: rgba(255,255,255,0.22); }
        .form-select option { background: #0d1528; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .btn-full {
            width: 100%; background: var(--blue); border: none;
            color: white; padding: 13px; border-radius: 10px;
            font-size: 15px; font-weight: 500; cursor: pointer;
            transition: all 0.25s; font-family: 'DM Sans', sans-serif;
            margin-top: 6px;
        }
        .btn-full:hover { background: var(--blue-glow); transform: translateY(-1px); }
        .otp-note {
            display: flex; align-items: flex-start; gap: 10px;
            background: rgba(46,127,255,0.08); border: 0.5px solid rgba(46,127,255,0.25);
            border-radius: 10px; padding: 12px 14px; font-size: 12px;
            color: var(--blue-accent); margin-bottom: 18px; line-height: 1.6;
        }
        .auth-switch { text-align: center; font-size: 13px; color: var(--muted); margin-top: 22px; }
        .auth-switch a { color: var(--blue-accent); text-decoration: none; }
        .auth-switch a:hover { text-decoration: underline; }
        .alert-error {
            background: rgba(239,68,68,0.1); border: 0.5px solid rgba(239,68,68,0.3);
            border-radius: 10px; padding: 12px 14px; font-size: 13px;
            color: #fca5a5; margin-bottom: 16px;
        }
        .alert-success {
            background: rgba(34,197,94,0.1); border: 0.5px solid rgba(34,197,94,0.3);
            border-radius: 10px; padding: 12px 14px; font-size: 13px;
            color: #86efac; margin-bottom: 16px;
        }
        .forgot-link { display: flex; justify-content: flex-end; margin-bottom: 18px; }
        .forgot-link a { font-size: 13px; color: var(--blue-accent); text-decoration: none; }
        .otp-input {
            width: 100%; background: rgba(255,255,255,0.06);
            border: 0.5px solid rgba(255,255,255,0.15); border-radius: 10px;
            padding: 16px; color: white; font-size: 28px; font-weight: 700;
            text-align: center; letter-spacing: 12px; outline: none;
            transition: border-color 0.2s; font-family: 'DM Sans', sans-serif;
        }
        .otp-input:focus { border-color: var(--blue-glow); }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <a href="/" class="logo">
            <div class="logo-box">HE</div>
            HyperEdge<span class="logo-accent"> Academy</span>
        </a>
        @yield('content')
    </div>
</div>
</body>
</html>
