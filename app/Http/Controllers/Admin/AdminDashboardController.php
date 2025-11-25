<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pemesanan;
use App\Models\Maskapai;
use App\Models\Tiket;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin
     */
    public function index()
    {
        // Statistik untuk admin
        $stats = [
            'users' => User::count(),
            'bookings' => Pemesanan::count(),
            'revenue' => Pemesanan::sum('harga_total') ?? 0,
            'airlines' => Maskapai::count(),
            'tickets' => Tiket::count(),
        ];

        // Ambil 10 pemesanan terbaru
        $recentBookings = Pemesanan::with(['user', 'tiket.maskapai'])
            ->orderBy('id_pemesanan', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}