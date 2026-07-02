<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Osoby;
use App\Models\Posty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Chatcontroller extends Controller
{
    public function chat(Request $request)
    {
        $nadawca = auth()->user()?->email;
        $adresat = $request->input('adresat');
        
        $profil = Auth::user();
        $posty = Posty::all();
        $osoby = Osoby::all();

        $wiadomosci = Chat::where(function($query) use ($adresat){
            $query->where('nadawca', Auth::user()->email)
                ->where('adresat', $adresat);
        })
        ->orWhere(function($query) use ($adresat){
            $query->where('nadawca', $adresat)
                ->where('adresat', Auth::user()->email);
        })
        ->get();

        return view('Glowna', compact('wiadomosci', 'profil', 'posty', 'osoby', 'adresat'));
    }
}
