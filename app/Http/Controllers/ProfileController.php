<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profilePhotoURL = $user->photo 
            ? asset('storage/' . $user->photo) 
            : asset('images/default.png');
        
        $hasPhoto = $user->photo ? true : false;

        return view('profile', compact('user', 'profilePhotoURL', 'hasPhoto')); 
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        // Update profile info
        if ($request->action === 'update_profile') {
            $request->validate([
                'username' => 'required|string|min:3|max:50|unique:user,username,' . $user->id_user . ',id_user',
                'name' => 'required|string|min:3|max:100',
                'password' => 'nullable|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/',
            ]);

            $user->username = $request->username;
            $user->name = $request->name;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();
            return back()->with('success', 'Profil berhasil diperbarui!');
        }

        // Upload & Edit Photo
        if ($request->action === 'upload' || $request->action === 'edit') {
            $request->validate([
                'photo' => 'required|image|mimes:jpeg,png,gif|max:5120',
            ]);

            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $path = $request->file('photo')->store('uploads', 'public');
            $user->photo = $path;
            $user->save();

            return back()->with('success', 'Foto profil berhasil disimpan!');
        }

        // Delete Photo
        if ($request->action === 'delete') {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = null;
            $user->save();

            return back()->with('success', 'Foto profil berhasil dihapus!');
        }

        return back();
    }
}