@php
    $routeName = request()->route()?->getName() ?? '';
    $pageTitle = match (true) {
        str_starts_with($routeName, 'obat.') => 'Manajemen Obat',
        str_starts_with($routeName, 'jadwal-periksa.') => 'Jadwal Periksa',
        str_starts_with($routeName, 'pasien.daftar-poli.') => 'Daftar Poli',
        str_starts_with($routeName, 'dokter.periksa.') => 'Periksa Pasien',
        str_starts_with($routeName, 'dokter.riwayat.') => 'Riwayat Pasien',
        default => 'Dashboard '.ucfirst(auth()->user()->role),
    };
@endphp
<header class="page-header">
    <div class="page-crumb"><span>Poliklinik</span><span aria-hidden="true">/</span><strong>{{ $pageTitle }}</strong></div>
    <div class="header-identity"><span>{{ auth()->user()->nama }}</span><small>{{ ucfirst(auth()->user()->role) }}</small></div>
</header>
<style>
    .page-header{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:0 0 24px;padding:14px 18px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 3px 12px rgba(15,23,42,.035)}
    .page-crumb{display:flex;align-items:center;gap:10px;color:#94a3b8;font-size:12px}.page-crumb strong{color:#1e293b;font-size:13px}
    .header-identity{display:flex;flex-direction:column;align-items:flex-end;gap:3px}.header-identity span{color:#1e293b;font-size:12px;font-weight:700}.header-identity small{color:#64748b;font-size:10px}
    @media(max-width:500px){.page-header{padding:12px;align-items:flex-start}.page-crumb{gap:6px}.header-identity{display:none}}
</style>
