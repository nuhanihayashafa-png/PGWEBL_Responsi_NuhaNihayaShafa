<?php

namespace App\Http\Controllers;

use App\Models\Pengepul;
use App\Models\Pasar;
use App\Models\Lahan;
use App\Models\Jalan; // Tambahkan sekalian untuk jalan
use Illuminate\Http\Request;

class TabelController extends Controller
{
    public function index()
    {
        return view('tabel', [
            'pengepul' => Pengepul::all(),
            'pasar'    => Pasar::all(),
            'lahan'    => Lahan::all(),
            'jalan'    => Jalan::all(),
        ]);
    }
}
