<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile ?? new Profile();
        return view('dashboard.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        // Validasi
        $request->validate([
            'bio' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'photo_url' => 'nullable|url|max:255',
        ]);

        // Update atau buat profil
        $profileData = $request->only(['bio', 'phone', 'photo_url']);
        $user->profile()->updateOrCreate([], $profileData);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    public function destroy()
    {
        // Hanya hapus akun, bukan profil
        $user = Auth::user();
        Auth::logout();
        $user->delete();
        return redirect('/');
    }
}
