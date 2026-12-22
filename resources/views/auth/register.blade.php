<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pasien - Poliklinik</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:28px;overflow-x:hidden;background:linear-gradient(135deg,#1e2d6b 0%,#2d4499 58%,#1a2d7a 100%);font-family:'Plus Jakarta Sans',Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;color:#1e293b}
        body:before,body:after{content:"";position:fixed;border-radius:50%;pointer-events:none;background:rgba(255,255,255,.055)}body:before{width:520px;height:520px;left:-220px;top:-190px}body:after{width:460px;height:460px;right:-170px;bottom:-210px}
        .auth-card{position:relative;z-index:1;width:min(560px,100%);padding:38px 42px;background:#fff;border:1px solid rgba(255,255,255,.7);border-radius:20px;box-shadow:0 28px 80px rgba(8,17,54,.28)}
        .brand{display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:26px}.brand-mark{display:grid;place-items:center;width:54px;height:54px;margin-bottom:13px;border-radius:16px;background:linear-gradient(140deg,#1e2d6b,#4162c6);box-shadow:0 8px 18px rgba(45,68,153,.25);color:#fff;font-size:27px;font-weight:700}.brand h1{margin:0;color:#1e2d6b;font-size:23px;letter-spacing:-.04em}.brand p{margin:7px 0 0;color:#94a3b8;font-size:13px}
        .error-box{margin:0 0 18px;padding:11px 13px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#b91c1c;font-size:13px;line-height:1.5}.field{min-width:0;margin-bottom:15px}.field label{display:block;margin:0 0 7px;color:#334155;font-size:12px;font-weight:700}.input-wrap{display:flex;align-items:center;gap:10px;min-height:44px;padding:0 12px;border:1px solid #dbe3ef;border-radius:9px;background:#f8fafc;transition:border-color .18s,box-shadow .18s,background .18s}.input-wrap:focus-within{border-color:#526fc0;background:#fff;box-shadow:0 0 0 4px rgba(45,68,153,.11)}.field-icon{width:17px;color:#8291ac;text-align:center;font-size:14px}.input-wrap input{width:100%;min-width:0;border:0;outline:0;background:transparent;color:#0f172a;font-family:inherit;font-size:13px}.input-wrap input::placeholder{color:#a8b3c4}.field-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.submit-button{display:flex;justify-content:center;align-items:center;gap:9px;width:100%;min-height:47px;margin-top:6px;border:0;border-radius:10px;background:linear-gradient(135deg,#1e2d6b,#2d4499);box-shadow:0 8px 18px rgba(45,68,153,.2);color:#fff;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;transition:transform .15s,box-shadow .15s}.submit-button:hover{transform:translateY(-1px);box-shadow:0 12px 22px rgba(45,68,153,.27)}.auth-switch{margin:20px 0 0;text-align:center;color:#94a3b8;font-size:13px}.auth-switch a{color:#2d4499;font-weight:800;text-decoration:none}.auth-switch a:hover{text-decoration:underline}.auth-footer{margin:23px 0 0;padding-top:16px;border-top:1px solid #eef2f7;color:#a0aec0;text-align:center;font-size:11px}
        @media(max-width:560px){body{padding:18px}.auth-card{padding:29px 22px;border-radius:16px}.field-grid{grid-template-columns:1fr;gap:0}}
    </style>
</head>
<body>
<main class="auth-card">
    <div class="brand">
        <span class="brand-mark" aria-hidden="true">✚</span>
        <h1>Daftar Pasien</h1>
        <p>Buat akun layanan Poliklinik</p>
    </div>

    @if ($errors->any())
        <div class="error-box" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.process') }}">
        @csrf
        <div class="field"><label for="nama">Nama Lengkap</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">●</span><input id="nama" type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" autocomplete="name" required></div></div>
        <div class="field"><label for="email">Email</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">✉</span><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required></div></div>
        <div class="field"><label for="alamat">Alamat</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">⌖</span><input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat tempat tinggal" autocomplete="street-address"></div></div>
        <div class="field-grid">
            <div class="field"><label for="no_hp">Nomor HP</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">⌕</span><input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" autocomplete="tel"></div></div>
            <div class="field"><label for="no_ktp">Nomor KTP</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">▤</span><input id="no_ktp" type="text" name="no_ktp" value="{{ old('no_ktp') }}" placeholder="Nomor identitas" inputmode="numeric"></div></div>
        </div>
        <div class="field"><label for="password">Password</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">●</span><input id="password" type="password" name="password" placeholder="Minimal 6 karakter" autocomplete="new-password" required></div></div>
        <div class="field"><label for="password_confirmation">Konfirmasi Password</label><div class="input-wrap"><span class="field-icon" aria-hidden="true">●</span><input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required></div></div>
        <button class="submit-button" type="submit"><span aria-hidden="true">＋</span> Buat Akun</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    <p class="auth-footer">Sistem informasi layanan Poliklinik</p>
</main>
</body>
</html>
