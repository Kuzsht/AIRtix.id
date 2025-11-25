<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Maskapai;
use Illuminate\Http\Request;

class AdminAirlineController extends Controller
{
    /**
     * Tampilkan daftar semua maskapai
     */
    public function index()
    {
        $airlines = Maskapai::orderBy('id_maskapai', 'desc')->get();
        
        return view('admin.airlines', compact('airlines'));
    }

    /**
     * Tambah maskapai baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_maskapai' => 'required|string|max:255|unique:maskapai,nama_maskapai',
            'harga_satukursi' => 'required|integer|min:1'
        ], [
            'nama_maskapai.required' => 'Nama maskapai harus diisi',
            'nama_maskapai.unique' => 'Nama maskapai sudah terdaftar',
            'harga_satukursi.required' => 'Harga per kursi harus diisi',
            'harga_satukursi.min' => 'Harga per kursi minimal Rp 1'
        ]);

        // Simpan maskapai baru
        Maskapai::create([
            'nama_maskapai' => $validated['nama_maskapai'],
            'harga_satukursi' => $validated['harga_satukursi']
        ]);

        return redirect()->route('admin.airlines')
            ->with('success', 'Maskapai berhasil ditambahkan!');
    }

    /**
     * Update maskapai
     */
    public function update(Request $request, $id)
    {
        // Cari maskapai
        $maskapai = Maskapai::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'nama_maskapai' => 'required|string|max:255|unique:maskapai,nama_maskapai,' . $id . ',id_maskapai',
            'harga_satukursi' => 'required|integer|min:1'
        ], [
            'nama_maskapai.required' => 'Nama maskapai harus diisi',
            'nama_maskapai.unique' => 'Nama maskapai sudah terdaftar',
            'harga_satukursi.required' => 'Harga per kursi harus diisi',
            'harga_satukursi.min' => 'Harga per kursi minimal Rp 1'
        ]);

        // Update maskapai
        $maskapai->update([
            'nama_maskapai' => $validated['nama_maskapai'],
            'harga_satukursi' => $validated['harga_satukursi']
        ]);

        return redirect()->route('admin.airlines')
            ->with('success', 'Maskapai berhasil diupdate!');
    }

    /**
     * Hapus maskapai
     */
    public function destroy($id)
    {
        // Cari maskapai
        $maskapai = Maskapai::findOrFail($id);

        // Cek apakah maskapai masih digunakan di tiket
        if ($maskapai->tiket()->count() > 0) {
            return redirect()->route('admin.airlines')
                ->with('error', 'Tidak dapat menghapus maskapai yang masih memiliki tiket terkait!');
        }

        // Hapus maskapai
        $maskapai->delete();

        return redirect()->route('admin.airlines')
            ->with('success', 'Maskapai berhasil dihapus!');
    }
}