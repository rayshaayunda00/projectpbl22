<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function showCompleteForm()
    {
        $user = Auth::user();
        
        // Jika data sudah lengkap, redirect ke home
        if ($user->phone !== 'Belum diisi' && $user->city !== 'Belum diisi') {
            return redirect()->route('home');
        }
        
        return view('auth.complete-profile', compact('user'));
    }

    public function completeProfile(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
        ]);

        Auth::user()->update([
            'phone' => $request->phone,
            'city' => $request->city,
            'address' => $request->address ?? '-',
        ]);

        return redirect()->route('home')->with('success', 'Profil berhasil dilengkapi!');
    }
}