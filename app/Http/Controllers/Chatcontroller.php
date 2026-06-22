<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Osoby;
use App\Models\Posty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Chatcontroller extends Controller
{
public function wiadomosci(Request $request){
    $nadawca = Auth::user();
    $adresat = $request['adresat'];
    $profil = Auth::user();
    $posty = Posty::all();
    $osoby = Osoby::all();
$wiadomosci = Chat::where('adresat', $adresat)
                  ->where('nadawca', $nadawca->email)
                  ->get();
//dd($adresat);
        return view('Glowna', compact('wiadomosci', 'profil', 'posty', 'osoby'));
}
}
