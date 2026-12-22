<aside class="sidebar">
    <a class="brand" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'dokter' ? route('dokter.dashboard') : route('pasien.dashboard')) }}">Poliklinik</a>
    <div class="role-label">{{ ucfirst(auth()->user()->role) }}</div>
    @if (auth()->user()->role === 'admin')
        <a class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}" href="{{ route('obat.index') }}">Manajemen Obat</a>
    @elseif (auth()->user()->role === 'dokter')
        <a class="nav-link {{ request()->routeIs('jadwal-periksa.*') ? 'active' : '' }}" href="{{ route('jadwal-periksa.index') }}">Jadwal Periksa</a>
        <a class="nav-link {{ request()->routeIs('dokter.periksa.*') ? 'active' : '' }}" href="{{ route('dokter.periksa.index') }}">Periksa Pasien</a>
        <a class="nav-link {{ request()->routeIs('dokter.riwayat.*') ? 'active' : '' }}" href="{{ route('dokter.riwayat.index') }}">Riwayat Pasien</a>
    @elseif (auth()->user()->role === 'pasien')
        <a class="nav-link {{ request()->routeIs('pasien.daftar-poli.*') ? 'active' : '' }}" href="{{ route('pasien.daftar-poli.index') }}">Daftar Poli</a>
    @endif
</aside>
<style>
    .sidebar{width:230px;min-height:100vh;background:#172554;color:#fff;padding:24px;box-sizing:border-box;flex-shrink:0}
    .brand{display:block;color:#fff;font-size:20px;font-weight:700;text-decoration:none;margin-bottom:32px}
    .role-label{font-size:12px;text-transform:uppercase;color:#bfdbfe;margin:0 0 10px}
    .nav-link{display:block;color:#dbeafe;text-decoration:none;padding:11px 13px;border-radius:7px}
    .nav-link:hover,.nav-link.active{background:#2563eb;color:#fff}
    @media(max-width:650px){.sidebar{width:100%;min-height:0;padding:16px}.brand{margin-bottom:12px}}
</style>
