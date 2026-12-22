<aside class="sidebar">
    <a class="sidebar-brand" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'dokter' ? route('dokter.dashboard') : route('pasien.dashboard')) }}">
        <img class="brand-logo" src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Bengkel Koding">
        <span class="brand-copy"><strong>Poliklinik</strong><small>{{ ucfirst(auth()->user()->role) }} Area</small></span>
    </a>

    <nav class="sidebar-nav" aria-label="Navigasi utama">
        @if (auth()->user()->role === 'admin')
            <p class="sidebar-heading">Menu Admin</p>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}" href="{{ route('obat.index') }}"><span class="nav-icon">✚</span>Manajemen Obat</a>
        @elseif (auth()->user()->role === 'dokter')
            <p class="sidebar-heading">Menu Dokter</p>
            <a class="nav-link {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}" href="{{ route('dokter.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('jadwal-periksa.*') ? 'active' : '' }}" href="{{ route('jadwal-periksa.index') }}"><span class="nav-icon">◷</span>Jadwal Periksa</a>
            <a class="nav-link {{ request()->routeIs('dokter.periksa.*') ? 'active' : '' }}" href="{{ route('dokter.periksa.index') }}"><span class="nav-icon">✚</span>Periksa Pasien</a>
            <a class="nav-link {{ request()->routeIs('dokter.riwayat.*') ? 'active' : '' }}" href="{{ route('dokter.riwayat.index') }}"><span class="nav-icon">◴</span>Riwayat Pasien</a>
        @else
            <p class="sidebar-heading">Menu Pasien</p>
            <a class="nav-link {{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}" href="{{ route('pasien.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('pasien.daftar-poli.*') ? 'active' : '' }}" href="{{ route('pasien.daftar-poli.index') }}"><span class="nav-icon">✚</span>Daftar Poli</a>
        @endif
    </nav>

    <div class="sidebar-profile">
        <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}</span>
        <span class="profile-copy"><strong>{{ auth()->user()->nama }}</strong><small>{{ auth()->user()->email }}</small></span>
    </div>
    <form class="sidebar-logout" method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"><span aria-hidden="true">↪</span>Keluar</button>
    </form>
</aside>

<style>
    body{font-family:'Plus Jakarta Sans',Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;background:#f1f5f9;color:#1e293b}
    .sidebar{width:260px;min-height:100vh;height:100vh;position:sticky;top:0;display:flex;flex-direction:column;flex-shrink:0;overflow-y:auto;color:#dbe4ff;background:linear-gradient(160deg,#1e2d6b 0%,#2d4499 60%,#1a2d7a 100%);box-shadow:4px 0 24px rgba(30,45,107,.2)}
    .sidebar-brand{display:flex;align-items:center;gap:12px;padding:22px 20px;border-bottom:1px solid rgba(255,255,255,.1);color:#fff;text-decoration:none}
    .brand-logo{display:block;width:42px;height:42px;flex:0 0 42px;border-radius:12px;object-fit:cover;box-shadow:0 4px 12px rgba(5,12,40,.2)}
    .brand-copy,.profile-copy{display:flex;flex-direction:column;min-width:0}.brand-copy strong{font-size:17px;line-height:1.35}.brand-copy small{font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#c7d2fe;margin-top:3px}
    .sidebar-nav{flex:1;padding:22px 12px}.sidebar-heading{margin:0 10px 12px;color:#a5b4fc;font-size:11px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
    .nav-link{display:flex;align-items:center;gap:12px;margin:4px 0;padding:11px 13px;border:1px solid transparent;border-radius:10px;color:#dbe4ff;text-decoration:none;font-size:13px;font-weight:500;transition:background .18s,color .18s,border-color .18s}
    .nav-link:hover{background:rgba(255,255,255,.1);color:#fff}.nav-link.active{background:linear-gradient(90deg,rgba(255,255,255,.2),rgba(255,255,255,.07));border-color:rgba(165,180,252,.8);color:#fff;font-weight:700}
    .nav-icon{display:grid;place-items:center;width:20px;height:20px;border-radius:6px;background:rgba(255,255,255,.1);font-size:15px}
    .sidebar-profile{display:flex;align-items:center;gap:10px;margin:0 14px;padding:14px 4px;border-top:1px solid rgba(255,255,255,.14)}
    .profile-avatar{display:grid;place-items:center;flex:0 0 36px;height:36px;border-radius:50%;background:#dbeafe;color:#1e3a8a;font-weight:800}
    .profile-copy strong,.profile-copy small{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.profile-copy strong{font-size:12px;color:#fff}.profile-copy small{font-size:10px;color:#c7d2fe;margin-top:3px}
    .sidebar-logout{padding:0 14px 16px}.sidebar-logout button{display:flex;justify-content:center;align-items:center;gap:9px;width:100%;padding:10px 12px;border:0;border-radius:9px;background:#ef4444;color:#fff;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:background .18s}.sidebar-logout button:hover{background:#dc2626}
    main{min-width:0}main h1{color:#172554;letter-spacing:-.02em}table{border-radius:12px;overflow:hidden}th{color:#475569;font-size:12px;text-transform:uppercase;letter-spacing:.04em}tbody tr:hover{background:#f8fafc}
    @media(max-width:700px){.shell{flex-direction:column}.sidebar{position:relative;width:100%;height:auto;min-height:0}.sidebar-nav{padding:14px 12px}.sidebar-profile{margin-top:0}main{padding:22px!important}}
</style>
