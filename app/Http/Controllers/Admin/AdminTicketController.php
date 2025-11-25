<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use App\Models\Maskapai;
use Illuminate\Http\Request;

class AdminTicketController extends Controller
{
    /**
     * Tampilkan daftar semua tiket
     */
    public function index()
    {
        $tickets = Tiket::with('maskapai')->orderBy('id_tiket', 'desc')->get();
        $airlines = Maskapai::orderBy('nama_maskapai')->get();
        
        return view('admin.tickets', compact('tickets', 'airlines'));
    }

    /**
     * Tambah tiket baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'asal_kota' => 'required|string|max:255',
            'tujuan_kota' => 'required|string|max:255|different:asal_kota',
            'id_maskapai' => 'required|integer|exists:maskapai,id_maskapai'
        ], [
            'asal_kota.required' => 'Kota asal harus diisi',
            'tujuan_kota.required' => 'Kota tujuan harus diisi',
            'tujuan_kota.different' => 'Kota asal dan tujuan tidak boleh sama',
            'id_maskapai.required' => 'Maskapai harus dipilih',
            'id_maskapai.exists' => 'Maskapai tidak valid'
        ]);

        // Cek apakah tiket dengan rute dan maskapai yang sama sudah ada
        $existingTicket = Tiket::where('asal_kota', $validated['asal_kota'])
            ->where('tujuan_kota', $validated['tujuan_kota'])
            ->where('id_maskapai', $validated['id_maskapai'])
            ->first();

        if ($existingTicket) {
            return redirect()->route('admin.tickets')
                ->with('error', 'Tiket dengan rute dan maskapai yang sama sudah ada!');
        }

        // Simpan tiket baru
        Tiket::create([
            'asal_kota' => $validated['asal_kota'],
            'tujuan_kota' => $validated['tujuan_kota'],
            'id_maskapai' => $validated['id_maskapai']
        ]);

        return redirect()->route('admin.tickets')
            ->with('success', 'Tiket berhasil ditambahkan!');
    }

    /**
     * Update tiket
     */
    public function update(Request $request, $id)
    {
        // Cari tiket
        $tiket = Tiket::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'asal_kota' => 'required|string|max:255',
            'tujuan_kota' => 'required|string|max:255|different:asal_kota',
            'id_maskapai' => 'required|integer|exists:maskapai,id_maskapai'
        ], [
            'asal_kota.required' => 'Kota asal harus diisi',
            'tujuan_kota.required' => 'Kota tujuan harus diisi',
            'tujuan_kota.different' => 'Kota asal dan tujuan tidak boleh sama',
            'id_maskapai.required' => 'Maskapai harus dipilih',
            'id_maskapai.exists' => 'Maskapai tidak valid'
        ]);

        // Cek apakah tiket dengan rute dan maskapai yang sama sudah ada (kecuali tiket yang sedang diedit)
        $existingTicket = Tiket::where('asal_kota', $validated['asal_kota'])
            ->where('tujuan_kota', $validated['tujuan_kota'])
            ->where('id_maskapai', $validated['id_maskapai'])
            ->where('id_tiket', '!=', $id)
            ->first();

        if ($existingTicket) {
            return redirect()->route('admin.tickets')
                ->with('error', 'Tiket dengan rute dan maskapai yang sama sudah ada!');
        }

        // Update tiket
        $tiket->update([
            'asal_kota' => $validated['asal_kota'],
            'tujuan_kota' => $validated['tujuan_kota'],
            'id_maskapai' => $validated['id_maskapai']
        ]);

        return redirect()->route('admin.tickets')
            ->with('success', 'Tiket berhasil diupdate!');
    }

    /**
     * Hapus tiket
     */
    public function destroy($id)
    {
        // Cari tiket
        $tiket = Tiket::findOrFail($id);

        // Cek apakah tiket masih digunakan di pemesanan
        if ($tiket->pemesanan()->count() > 0) {
            return redirect()->route('admin.tickets')
                ->with('error', 'Tidak dapat menghapus tiket yang masih memiliki pemesanan terkait!');
        }

        // Hapus tiket
        $tiket->delete();

        return redirect()->route('admin.tickets')
            ->with('success', 'Tiket berhasil dihapus!');
    }
}