<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Logowaniecontroller extends Controller
{
public function logowanie(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            
            $request->session()->regenerate();

            return redirect()->intended('/glowna'); 
        }

        return back()->withErrors([
            'email' => 'Błędny email lub hasło.',
        ])->onlyInput('email');
    }
    public function wylogowanie(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/panel');
    }
}
