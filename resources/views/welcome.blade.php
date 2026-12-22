<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Poliklinik</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#eff6ff;color:#0f172a;font:16px Arial,sans-serif}
        .card{width:min(620px,100%);padding:42px;background:#fff;border:1px solid #dbeafe;border-radius:18px;box-shadow:0 18px 50px #1e3a8a12}
        .eyebrow{color:#2563eb;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:13px}
        h1{font-size:38px;margin:12px 0}p{color:#475569;line-height:1.6}.actions{display:flex;gap:12px;margin-top:26px;flex-wrap:wrap}
        .button{display:inline-block;padding:12px 18px;background:#2563eb;color:white;border-radius:8px;text-decoration:none;font-weight:600}.button.secondary{background:#e2e8f0;color:#0f172a}
        @media(max-width:500px){.card{padding:28px}h1{font-size:30px}}
    </style>
</head>
<body>
<main class="card">
    <div class="eyebrow">Layanan Kesehatan</div>
    <h1>Poliklinik</h1>
    <p>Masuk untuk mengelola obat, jadwal dokter, pendaftaran poli, dan pemeriksaan pasien sesuai peran Anda.</p>
    <div class="actions">
        @auth
            <a class="button" href="{{ route(auth()->user()->role.'.dashboard') }}">Buka Dashboard</a>
        @else
            <a class="button" href="{{ route('login') }}">Masuk</a>
            <a class="button secondary" href="{{ route('register') }}">Daftar Pasien</a>
        @endauth
    </div>
</main>
</body>
</html>
