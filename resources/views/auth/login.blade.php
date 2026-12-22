<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Poliklinik</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f3f4f6; display:grid; place-items:center; min-height:100vh; }
        .card { background:white; padding:32px; border-radius:12px; width:min(400px, calc(100% - 40px)); box-shadow:0 10px 30px #0001; }
        input { width:100%; padding:10px; margin:6px 0 14px; box-sizing:border-box; }
        button { width:100%; padding:11px; border:0; border-radius:6px; background:#2563eb; color:white; cursor:pointer; }
        .error { color:#b91c1c; }
    </style>
</head>
<body>
<main class="card">
    <h1>Login</h1>
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="{{ route('login.process') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pasien</a></p>
</main>
</body>
</html>
