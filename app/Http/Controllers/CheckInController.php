<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckInController extends Controller
{
    public function index()
    {
        $id_user = Auth::id();
        
        // Ambil pemesanan yang belum check-in
        $pendingBookings = Pemesanan::with(['tiket.maskapai'])
            ->where('id_user', $id_user)
            ->where('checkin', 0)
            ->orderBy('tanggal_keberangkatan', 'asc')
            ->orderBy('id_pemesanan', 'desc')
            ->get();

        return view('checkin', compact('pendingBookings'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'id_pemesanan' => 'required|integer|exists:pemesanan,id_pemesanan',
        ]);

        $id_user = Auth::id();
        $id_pemesanan = $request->id_pemesanan;

        // Validasi bahwa pemesanan milik user ini dan belum check-in
        $pemesanan = Pemesanan::where('id_pemesanan', $id_pemesanan)
            ->where('id_user', $id_user)
            ->where('checkin', 0)
            ->first();

        if (!$pemesanan) {
            return redirect()->route('checkin')
                ->with('error', 'Pemesanan tidak valid atau sudah check-in!');
        }

        // Update status check-in
        $pemesanan->checkin = 1;
        $pemesanan->save();

        return redirect()->route('checkin')
            ->with('success', 'Check-in berhasil! Selamat menikmati penerbangan!');
    }
}