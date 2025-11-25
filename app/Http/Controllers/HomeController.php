<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Maskapai;
use App\Models\Tiket;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('landing', [
            'totalTiket' => Tiket::count(),
            'totalMaskapai' => Maskapai::count(),
            'totalPemesanan' => Pemesanan::count(),
            'totalUser' => User::count(),
        ]);
    }
}