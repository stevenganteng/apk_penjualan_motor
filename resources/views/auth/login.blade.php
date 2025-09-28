<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Penjualan Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin:0; min-height:100vh; font-family: 'Inter', system-ui; color:#e5e7eb }
        .page { position:relative; min-height:100vh; display:grid; place-items:center; overflow:hidden }
        .bg-image { position:absolute; inset:0; background:
            linear-gradient(180deg, rgba(11,18,32,.85), rgba(15,23,42,.92)),
            url('https://images.unsplash.com/photo-1516908205727-40afad9449d0?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat;
            filter: saturate(1.1) contrast(1.05);
        }
        .grain { position:absolute; inset:0; pointer-events:none; opacity:.12; background-image:url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 160 160"><defs><radialGradient id="g" cx="0" cy="0" r="1"><stop offset="0" stop-color="%23fff" stop-opacity=".12"/><stop offset="1" stop-color="%23000" stop-opacity="0"/></radialGradient></defs><rect width="160" height="160" fill="url(%23g)"/></svg>'); background-size:160px 160px; mix-blend-mode:overlay }
        .card { position:relative; width: 100%; max-width: 400px; background: rgba(17,24,39,.7); border:1px solid #1f2937; border-radius: 16px; padding: 22px; box-shadow: 0 10px 30px rgba(0,0,0,.35) }
        .title { margin:0 0 8px; font-weight:800; font-size:22px }
        .muted { color:#94a3b8; margin:0 0 16px }
        label { display:block; margin-bottom:6px; color:#cbd5e1; font-weight:600 }
        input { width:100%; padding:10px 12px; border-radius:10px; background:#0b1220; border:1px solid #1f2937; color:#e5e7eb }
        .btn { width:100%; background:#2563eb; color:#fff; border:none; padding:10px 12px; border-radius:10px; cursor:pointer; font-weight:700; margin-top:10px }
        .error { color:#fca5a5; font-size:13px; margin-top:6px }
        .brand { text-align:center; margin-bottom:12px; font-weight:800 }
        .badge { position:absolute; top:18px; left:18px; background:rgba(2,6,23,.5); border:1px solid #1f2937; padding:6px 10px; border-radius:999px; font-weight:600; font-size:12px; letter-spacing:.3px }
        .logo { display:flex; align-items:center; justify-content:center; gap:8px; margin-bottom:10px; color:#e5e7eb }
        .logo svg { width:22px; height:22px }
    </style>
    </head>
<body>
    <div class="page">
        <div class="bg-image"></div>
        <div class="grain"></div>
        <div class="badge">Aplikasi Penjualan Motor</div>
        <div class="card">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 16h3l3-4h4l3 4h5" stroke="#60a5fa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 16a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm16 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" stroke="#93c5fd" stroke-width="1.5"/></svg>
                <strong>Penjualan Motor</strong>
            </div>
        <div class="brand">Penjualan Motor</div>
        <h1 class="title">Masuk</h1>
        <p class="muted">Silakan login untuk masuk ke dashboard</p>
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div style="margin-bottom:12px">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div style="margin-bottom:12px">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px">
                <input type="checkbox" id="remember" name="remember" value="1" style="width:auto">
                <label for="remember" style="margin:0">Ingat saya</label>
            </div>
            <button class="btn" type="submit">Login</button>
        </form>
        </div>
    </div>
</body>
</html>


