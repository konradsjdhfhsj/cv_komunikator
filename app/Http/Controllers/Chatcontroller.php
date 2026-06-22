<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Osoby; // Pamiętaj o zaimportowaniu modelu użytkownika
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Chatcontroller extends Controller
{
    // 1. WYŚWIETLANIE CZATU
    public function Chat($id_adresat)
    {
        $nadawca = Auth::id();

        // Upewniamy się, że adresat istnieje w bazie (w modelach Osoba)
        $adresat = Osoby::findOrFail($id_adresat);

        // Pobieramy wiadomości w obie strony (Ty do niego i On do Ciebie)
        $wiadomosc = Chat::where(function($query) use ($nadawca, $id_adresat) {
            $query->where('id_nadawca', $nadawca)->where('id_adresat', $id_adresat);
        })->orWhere(function($query) use ($nadawca, $id_adresat) {
            $query->where('id_nadawca', $id_adresat)->where('id_adresat', $nadawca);
        })
        ->orderBy('created_at', 'asc')
        ->get(); // Koniecznie .get() na końcu!

        // Pobieramy listę wszystkich osób, żeby nadal wyświetlać panel boczny
        $osoby = Osoby::where('id', '!=', $nadawca)->get();

        // Zwracamy widok główny przekazując wiadomości, aktywnego adresata i listę osób
        return view('Glowna', compact('wiadomosc', 'adresat', 'osoby'));
    }

    // 2. WYSYŁANIE WIADOMOŚCI
    public function Dodajwiasomosc(Request $request, $id_adresat)
    {
        $validate = $request->validate([
            'wiadomosc' => 'required|string|max:255',
        ]);

        $zdj = null;
        if($request->hasFile('zdj')){
            $zdj = $request->file('zdj')->store('posts', 'public');
        }

        // Tworzymy nową wiadomość w bazie
        Chat::create([
            'id_nadawca' => Auth::id(),
            'id_adresat' => $id_adresat, // ID bierzemy bezpośrednio z adresu URL
            'wiadomosc'  => $validate['wiadomosc'],
            'zdj'        => $zdj // Jeśli masz taką kolumnę w tabeli chats
        ]);

        // Po wysłaniu odświeżamy ten sam czat
        return redirect('/chat/' . $id_adresat)->with('success', 'Wysłano wiadomość');
    }
}
