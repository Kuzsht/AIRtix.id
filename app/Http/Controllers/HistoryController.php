<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $id_user = Auth::id();
        
        // Ambil semua pemesanan user dengan relasi tiket dan maskapai
        $bookings = Pemesanan::with(['tiket.maskapai'])
            ->where('id_user', $id_user)
            ->orderBy('id_pemesanan', 'desc')
            ->get();

        return view('history', compact('bookings'));
    }
}