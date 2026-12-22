<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Jadwal Periksa</title>
<style>body{margin:0;font:15px Arial,sans-serif;background:#f1f5f9;color:#0f172a}.shell{display:flex;min-height:100vh}main{padding:32px;flex:1;max-width:1100px}.top{display:flex;justify-content:space-between;align-items:center}.btn{display:inline-block;padding:9px 13px;background:#2563eb;color:#fff;text-decoration:none;border:0;border-radius:6px;cursor:pointer}.danger{background:#dc2626}.flash{padding:12px;background:#dcfce7;color:#166534;border-radius:6px;margin:16px 0}table{width:100%;background:#fff;border-collapse:collapse;margin-top:18px}th,td{text-align:left;padding:13px;border-bottom:1px solid #e2e8f0}.actions{display:flex;gap:8px;align-items:center}.muted{color:#64748b}</style></head>
<body><div class="shell">
@include('components.partials.sidebar')
<main>
    @include('components.partials.header')
    <div class="top"><h1>Jadwal Periksa</h1><a class="btn" href="{{ route('jadwal-periksa.create') }}">Tambah Jadwal</a></div>
    @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="flash" style="background:#fee2e2;color:#991b1b">{{ $errors->first() }}</div>@endif
    <table><thead><tr><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($jadwal as $item)
        <tr><td>{{ $item->hari }}</td><td>{{ substr($item->jam_mulai, 0, 5) }}</td><td>{{ substr($item->jam_selesai, 0, 5) }}</td><td>{{ ucfirst($item->status) }}</td>
            <td><div class="actions"><a class="btn" href="{{ route('jadwal-periksa.edit', $item) }}">Edit</a><form method="POST" action="{{ route('jadwal-periksa.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form></div></td></tr>
    @empty<tr><td colspan="5" class="muted">Belum ada jadwal periksa.</td></tr>
    @endforelse
    </tbody></table><div style="margin-top:18px">{{ $jadwal->links() }}</div>
</main></div></body></html>
