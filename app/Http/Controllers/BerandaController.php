<?php

namespace App\Http\Controllers;

use App\Models\Pengepul;
use App\Models\Pasar;
use App\Models\Lahan;
use App\Models\Jalan;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'total_pengepul' => Pengepul::count(),
            'total_pasar'    => Pasar::count(),
            'total_lahan'    => Lahan::count(),
            'total_jalan'    => Jalan::count(),
        ]);
    }
}
