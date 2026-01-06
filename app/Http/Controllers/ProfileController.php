<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'bio' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'photo_url' => 'nullable|url',
        ]);

        $user = Auth::user();
        
        // Pastikan profile ada
        if (!$user->profile) {
            $user->profile()->create($request->only('bio', 'phone', 'photo_url'));
        } else {
            $user->profile->update($request->only('bio', 'phone', 'photo_url'));
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}