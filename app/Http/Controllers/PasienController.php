<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.role', ['title' => 'Dashboard Pasien', 'role' => 'Pasien']);
    }
}
