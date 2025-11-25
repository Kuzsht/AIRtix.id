<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    /**
     * Tampilkan daftar semua pemesanan
     */
    public function index()
    {
        // Ambil semua pemesanan dengan relasi
        $bookings = Pemesanan::with(['user', 'tiket.maskapai'])
            ->orderBy('id_pemesanan', 'desc')
            ->get();

        // Hitung statistik
        $totalBookings = $bookings->count();
        $totalRevenue = $bookings->sum('harga_total');
        $checkedIn = $bookings->where('checkin', 1)->count();
        $pending = $bookings->where('checkin', 0)->count();

        return view('admin.bookings', compact(
            'bookings',
            'totalBookings',
            'totalRevenue',
            'checkedIn',
            'pending'
        ));
    }

    /**
     * Toggle status check-in pemesanan
     */
    public function toggleCheckin($id)
    {
        // Cari pemesanan
        $pemesanan = Pemesanan::findOrFail($id);

        // Toggle status check-in (0 -> 1 atau 1 -> 0)
        $pemesanan->checkin = $pemesanan->checkin == 1 ? 0 : 1;
        $pemesanan->save();

        $status = $pemesanan->checkin == 1 ? 'sudah check-in' : 'belum check-in';

        return redirect()->route('admin.bookings')
            ->with('success', 'Status pemesanan berhasil diubah menjadi ' . $status . '!');
    }

    /**
     * Hapus pemesanan
     */
    public function destroy($id)
    {
        // Cari pemesanan
        $pemesanan = Pemesanan::findOrFail($id);

        // Simpan kode pemesanan untuk pesan
        $kodePemesanan = $pemesanan->kode_pemesanan;

        // Hapus pemesanan
        $pemesanan->delete();

        return redirect()->route('admin.bookings')
            ->with('success', 'Pemesanan ' . $kodePemesanan . ' berhasil dihapus!');
    }
}