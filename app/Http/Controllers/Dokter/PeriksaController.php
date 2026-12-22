<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PeriksaController extends Controller
{
    public function index(): View
    {
        $pendaftaran = DaftarPoli::with('pasien', 'jadwal')
            ->whereHas('jadwal', fn ($query) => $query->where('id_dokter', Auth::id()))
            ->whereDoesntHave('periksa')->latest()->paginate(10);

        return view('dokter.periksa.index', compact('pendaftaran'));
    }

    public function create(DaftarPoli $daftarPoli): View
    {
        abort_unless($daftarPoli->jadwal()->where('id_dokter', Auth::id())->exists(), 404);
        abort_if($daftarPoli->periksa()->exists(), 404);

        return view('dokter.periksa.create', compact('daftarPoli'));
    }

    public function store(Request $request, DaftarPoli $daftarPoli): RedirectResponse
    {
        abort_unless($daftarPoli->jadwal()->where('id_dokter', Auth::id())->exists(), 404);
        abort_if($daftarPoli->periksa()->exists(), 404);
        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:5000'],
            'biaya_periksa' => ['required', 'integer', 'min:0'],
        ]);

        Periksa::create([...$data, 'id_daftar_poli' => $daftarPoli->id, 'tgl_periksa' => now()]);

        return redirect()->route('dokter.riwayat.index')->with('success', 'Pemeriksaan berhasil disimpan.');
    }
}
