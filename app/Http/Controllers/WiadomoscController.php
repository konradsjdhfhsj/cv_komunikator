<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Osoby;
use App\Models\Posty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WiadomoscController extends Controller
{
    public function chat(Request $request)
    {
    $wiadomosci = $request->validate ([
        'tresc' => 'required|string|max:255',
        'adresat' => 'required|string|max:255',
        //'id_adresat' => 'required|string|max:255'
    ]);

    Chat::create([
        'wiadomosc' => $wiadomosci ['tresc'],
        'nadawca' => Auth:: user()->email,
        'id_nadawca' => Auth::user()->id, 
        //'id_adresat' => $wiadomosci['id_adresat'],
        'adresat' => $wiadomosci ['adresat'],
        'avatar'=> Auth::user()->avatar,
        'daten' => now(),
    ]);
    return redirect('/glowna');
}
}