<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Chatcontroller extends Controller
{
    public function Dodajwiasomosc(Request $request, $id_adresat){
        $validate = $request->validate([
            'wiadomosc' => 'required|string|max:255',
            'adresat' => 'required|integer|max:255',    
        ]);
        $zdj = null;
        if($request->hasFile('zdj')){
            $zdj = $request->file('zdj')->store('posts', 'public');
        }
        $id_adresat = Chat::findOrFail($id_adresat);
        Chat::create([
            'adresat' => $validate['adresat'],
            'nadawca' => Auth::user(),
            'id_nadawca'=>Auth::id(),
            'id_adresat'=>$id_adresat,
            'wiadomosc'=>$validate['wiadomosc'],
        ]);
        return redirect('/glowna')->with('succes', 'Wysłano wiadomość');
    }
}
