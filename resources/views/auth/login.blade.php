<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Poliklinik</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;overflow-x:hidden;background:linear-gradient(135deg,#1e2d6b 0%,#2d4499 58%,#1a2d7a 100%);font-family:'Plus Jakarta Sans',Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;color:#1e293b}
        body:before,body:after{content:"";position:fixed;border-radius:50%;pointer-events:none;background:rgba(255,255,255,.055)}body:before{width:520px;height:520px;left:-220px;top:-190px}body:after{width:460px;height:460px;right:-170px;bottom:-210px}
        .auth-card{position:relative;z-index:1;width:min(440px,100%);padding:40px;background:#fff;border:1px solid rgba(255,255,255,.7);border-radius:20px;box-shadow:0 28px 80px rgba(8,17,54,.28)}
        .brand{display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:30px}.brand-mark{display:grid;place-items:center;width:58px;height:58px;margin-bottom:16px;border-radius:17px;background:linear-gradient(140deg,#1e2d6b,#4162c6);box-shadow:0 8px 18px rgba(45,68,153,.25);color:#fff;font-size:29px;font-weight:700}.brand h1{margin:0;color:#1e2d6b;font-size:25px;letter-spacing:-.04em}.brand p{margin:8px 0 0;color:#94a3b8;font-size:13px}
        .error-box{margin:0 0 20px;padding:12px 14px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#b91c1c;font-size:13px;line-height:1.5}
        .field{margin-bottom:18px}.field label{display:block;margin:0 0 8px;color:#334155;font-size:13px;font-weight:700}.input-wrap{display:flex;align-items:center;gap:11px;min-height:48px;padding:0 13px;border:1px solid #dbe3ef;border-radius:10px;background:#f8fafc;transition:border-color .18s,box-shadow .18s,background .18s}.input-wrap:focus-within{border-color:#526fc0;background:#fff;box-shadow:0 0 0 4px rgba(45,68,153,.11)}.field-icon{width:18px;color:#8291ac;text-align:center;font-size:15px}.input-wrap input{width:100%;min-width:0;border:0;outline:0;background:transparent;color:#0f172a;font-family:inherit;font-size:14px}.input-wrap input::placeholder{color:#a8b3c4}
        .submit-button{display:flex;justify-content:center;align-items:center;gap:9px;width:100%;min-height:48px;margin-top:8px;border:0;border-radius:10px;background:linear-gradient(135deg,#1e2d6b,#2d4499);box-shadow:0 8px 18px rgba(45,68,153,.2);color:#fff;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;transition:transform .15s,box-shadow .15s}.submit-button:hover{transform:translateY(-1px);box-shadow:0 12px 22px rgba(45,68,153,.27)}.submit-button:focus-visible,a:focus-visible{outline:3px solid #93c5fd;outline-offset:3px}
        .auth-switch{margin:22px 0 0;text-align:center;color:#94a3b8;font-size:13px}.auth-switch a{color:#2d4499;font-weight:800;text-decoration:none}.auth-switch a:hover{text-decoration:underline}.auth-footer{margin:26px 0 0;padding-top:18px;border-top:1px solid #eef2f7;color:#a0aec0;text-align:center;font-size:11px}
        @media(max-width:480px){.auth-card{padding:30px 24px;border-radius:16px}.brand{margin-bottom:25px}}
    </style>
</head>
<body>
<main class="auth-card">
    <div class="brand">
        <span class="brand-mark" aria-hidden="true">✚</span>
        <h1>Poliklinik</h1>
        <p>Masuk ke akun layanan kesehatan Anda</p>
    </div>

    @if ($errors->any())
        <div class="error-box" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.process') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap"><span class="field-icon" aria-hidden="true">✉</span><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="username" required autofocus></div>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <div class="input-wrap"><span class="field-icon" aria-hidden="true">●</span><input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required></div>
        </div>
        <button class="submit-button" type="submit"><span aria-hidden="true">↪</span> Masuk</button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pasien</a></p>
    <p class="auth-footer">Sistem informasi layanan Poliklinik</p>
</main>
</body>
</html>
