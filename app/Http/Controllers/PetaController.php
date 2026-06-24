<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // Opsional tergantung versi Laravel, tapi aman ditambahkan

class PetaController extends Controller
{
    // Pastikan fungsi index() ini ada dan tertulis dengan benar
    public function index()
    {
        return view('peta');
    }
}
