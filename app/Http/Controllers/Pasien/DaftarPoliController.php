<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DaftarPoliController extends Controller
{
    public function index(): View
    {
        $pendaftaran = DaftarPoli::with(['jadwal.dokter.poli', 'periksa'])
            ->where('id_pasien', Auth::id())->latest()->paginate(10);

        return view('pasien.daftar-poli.index', compact('pendaftaran'));
    }

    public function create(): View
    {
        $jadwal = JadwalPeriksa::with(['dokter.poli'])->where('status', 'aktif')->orderBy('hari')->orderBy('jam_mulai')->get();

        return view('pasien.daftar-poli.create', compact('jadwal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_jadwal' => ['required', 'exists:jadwal_periksa,id'],
            'keluhan' => ['required', 'string', 'max:2000'],
        ]);
        $schedule = JadwalPeriksa::where('status', 'aktif')->findOrFail($data['id_jadwal']);
        $today = now()->toDateString();
        $number = DaftarPoli::where('id_jadwal', $schedule->id)->whereDate('created_at', $today)->count() + 1;

        DaftarPoli::create([...$data, 'id_pasien' => Auth::id(), 'no_antrian' => $number]);

        return redirect()->route('pasien.daftar-poli.index')->with('success', 'Pendaftaran poli berhasil dibuat.');
    }
}
