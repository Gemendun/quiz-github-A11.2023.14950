<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body { font-family:Arial,sans-serif; background:#f3f4f6; margin:0; }
        header { background:#1d4ed8; color:white; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        main { padding:32px; }
        .card { background:white; border-radius:12px; padding:24px; max-width:700px; box-shadow:0 10px 30px #0001; }
        button { border:0; background:#dc2626; color:white; padding:9px 14px; border-radius:6px; cursor:pointer; }
    </style>
</head>
<body>
<header>
    <strong>Poliklinik</strong>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>
<main>
    <div class="card">
        <h1>{{ $title }}</h1>
        <p>Login berhasil sebagai <strong>{{ $role }}</strong>: {{ auth()->user()->nama }}</p>
    </div>
</main>
</body>
</html>
