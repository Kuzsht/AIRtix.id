<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\Maskapai;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        // Ambil semua tiket dengan relasi maskapai
        $tickets = Tiket::with('maskapai')
            ->orderBy('asal_kota')
            ->orderBy('tujuan_kota')
            ->get();

        return view('search', compact('tickets'));
    }
}