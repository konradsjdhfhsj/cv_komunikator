<?php

namespace App\Http\Controllers;

use App\Mail\Mailpowitalny;
use App\Models\Chat;
use App\Models\Osoby;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class Rejestracjacontroller extends Controller
{
    public function rejestracja(Request $request)
{
    $validated = $request->validate([
        'imie' => 'required|string|max:255',
        'nazwisko' => 'required|string|max:255',
        'wiek' => 'required|integer|max:255', 
        'email' => 'required|string|email|max:255|unique:osoby', 
        'password' => 'required|string|min:8|',
    ]);

    $user = Osoby::create([
        'imie' => $validated['imie'],
        'nazwisko' => $validated['nazwisko'],
        'email' => $validated['email'],
        'wiek' => $validated['wiek'],
        'password' => Hash::make($validated['password']),
        'avatar' => 'avatars/dus.png',
    ]);
    //dd($validated);
    Mail::to($user->email)->send(new Mailpowitalny());

    return redirect('/panel')->with('success', 'Zarejestrowano pomyślnie. Proszę zajrzeć do skrzynki.');
}

}
