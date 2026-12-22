<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Periksa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        $riwayat = Periksa::with('daftarPoli.pasien', 'daftarPoli.jadwal')
            ->whereHas('daftarPoli.jadwal', fn ($query) => $query->where('id_dokter', Auth::id()))
            ->latest('tgl_periksa')->paginate(10);

        return view('dokter.riwayat.index', compact('riwayat'));
    }
}
