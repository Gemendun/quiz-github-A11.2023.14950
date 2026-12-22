<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Poliklinik</title>
    <style>
        body{margin:0;background:#f1f5f9;color:#0f172a;font:15px Arial,sans-serif}
        .shell{display:flex;min-height:100vh}
        main{flex:1;padding:32px}
        .card{max-width:760px;padding:26px;background:#fff;border-radius:12px;box-shadow:0 8px 24px #0f172a0d}
        .card h1{margin-top:0}
        .quick-links{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}
        .quick-links a{padding:10px 14px;border-radius:7px;background:#2563eb;color:#fff;text-decoration:none}
    </style>
</head>
<body>
<div class="shell">
    @include('components.partials.sidebar')
    <main>
    @include('components.partials.header')
        <section class="card">
            <h1>{{ $title }}</h1>
            <p>Selamat datang, <strong>{{ auth()->user()->nama }}</strong>.</p>
            <p>Anda masuk sebagai {{ strtolower($role) }}. Pilih modul dari sidebar untuk melanjutkan pekerjaan.</p>
            <div class="quick-links">
                @if ($role === 'Admin')
                    <a href="{{ route('obat.index') }}">Manajemen Obat</a>
                @elseif ($role === 'Dokter')
                    <a href="{{ route('dokter.periksa.index') }}">Periksa Pasien</a>
                    <a href="{{ route('dokter.riwayat.index') }}">Riwayat Pasien</a>
                @else
                    <a href="{{ route('pasien.daftar-poli.index') }}">Daftar Poli</a>
                @endif
            </div>
        </section>
    </main>
</div>
</body>
</html>
