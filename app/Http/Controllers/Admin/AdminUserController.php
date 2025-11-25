<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    /**
     * Tampilkan daftar semua user
     */
    public function index()
    {
        $users = User::orderBy('id_user', 'desc')->get();
        
        return view('admin.users', compact('users'));
    }

    /**
     * Update role user (admin/user)
     */
    public function updateRole(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'role' => 'required|in:admin,user'
        ]);

        // Cari user
        $user = User::findOrFail($id);

        // Tidak boleh mengubah role diri sendiri
        if ($user->id_user == auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Tidak dapat mengubah role sendiri!');
        }

        // Update role
        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.users')
            ->with('success', 'Role user berhasil diubah menjadi ' . $request->role . '!');
    }

    /**
     * Hapus user
     */
    public function destroy($id)
    {
        // Cari user
        $user = User::findOrFail($id);

        // Tidak boleh menghapus diri sendiri
        if ($user->id_user == auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        // Hapus foto profil jika ada
        if (!empty($user->photo) && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        // Hapus user (cascade akan menghapus pemesanan terkait jika ada foreign key)
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User berhasil dihapus!');
    }
}