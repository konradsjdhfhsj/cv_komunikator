<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Osoby;
use App\Models\Posty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Glownacontroller extends Controller
{
    public function glowna() // wyświetlanie (postów oraz profila i dancyh z chatu)
    {
        $posty = Posty::all();
        $osoby = Osoby::all();
        $profil = Auth::user();
        //$posty = Posty::with('autor')->get();

        return view('Glowna', compact('posty', 'profil', 'osoby'));
    }

    public function aktprofil(Request $request) //Aktualizacja danych profila
    {
        $request->validate([
            'imie' => 'required|string|max:255',
            'nazwisko' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $profil = Auth::user();

        $profil->imie = $request->imie;
        $profil->nazwisko = $request->nazwisko;
        $profil->email = $request->email;

        if ($request->hasFile('avatar')) {

            if ($profil->avatar && Storage::disk('public')->exists($profil->avatar)) {
                Storage::disk('public')->delete($profil->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');

            $profil->avatar = $path;      
        }

        $profil->save(); //wylogowanie
        

        return redirect('/glowna');
    }
        public function wylogowanie(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/panel');
    }
}