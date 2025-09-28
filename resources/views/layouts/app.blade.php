<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Aplikasi Penjualan Motor' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --bg: #0f172a; --card: #111827; --muted: #94a3b8; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Apple Color Emoji','Segoe UI Emoji'; background: linear-gradient(180deg,#0b1220,#0f172a); color: #e5e7eb; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .navbar { display:flex; align-items:center; justify-content:space-between; background: rgba(17,24,39,.6); backdrop-filter: blur(8px); border:1px solid #1f2937; border-radius: 12px; padding: 12px 16px; }
        .brand { font-weight: 700; color:#fff; text-decoration:none; letter-spacing:.2px }
        .nav a { color:#cbd5e1; text-decoration:none; margin-right:12px; padding:8px 12px; border-radius:8px }
        .nav a.active, .nav a:hover { background:#1f2937; color:#fff }
        .btn { background: var(--primary); color: #fff; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; font-weight:600 }
        .btn.secondary { background:#1f2937; color:#e5e7eb; border:1px solid #374151 }
        .card { background: rgba(17,24,39,.6); border:1px solid #1f2937; border-radius: 14px; padding: 16px; }
        .grid { display:grid; gap:16px }
        .grid.cols-3 { grid-template-columns: repeat(3, minmax(0,1fr)); }
        .muted { color: var(--muted) }
        table { width:100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #1f2937; text-align:left }
        th { color:#cbd5e1; font-weight:600 }
        .actions { display:flex; gap:8px }
        input, select, textarea { width:100%; padding:10px 12px; border-radius:10px; background:#0b1220; border:1px solid #1f2937; color:#e5e7eb }
        .heading { font-size: 20px; font-weight: 700; margin: 0 0 12px }
        .flash { padding: 10px 12px; border-radius:8px; margin-bottom:12px; background:#052e16; border:1px solid #14532d; color:#86efac }
        .toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px }
        @media (max-width: 900px) { .grid.cols-3 { grid-template-columns: 1fr; } .nav { display:flex; gap:8px; flex-wrap:wrap } }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <a class="brand" href="{{ route('dashboard') }}">Penjualan Motor</a>
            <div class="nav">
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('motors.index') }}" class="{{ request()->routeIs('motors.*') ? 'active' : '' }}">Motor</a>
                    <a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">Penjualan</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn secondary">Logout</button>
                    </form>
                @endauth
            </div>
        </div>

        <div style="height:16px"></div>
        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <div class="content">
            @yield('content')
        </div>
    </div>
</body>
</html>


