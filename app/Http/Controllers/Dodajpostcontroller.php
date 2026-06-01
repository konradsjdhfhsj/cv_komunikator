<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Posty;


class Dodajpostcontroller extends Controller{

public function post(Request $request)
{
    $validated = $request->validate([
        'tytul'   => 'nullable|string|max:255',
        'tresc'   => 'nullable|string|max:255',
        'zdjecie' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $sciezka = null;
    if($request->hasFile('zdjecie')){
        $sciezka = $request->file('zdjecie')->store('posts', 'public');
    }
    Posty::create([
        'tytul'    => $validated['tytul'] ?? null,
        'tresc'    => $validated['tresc'] ?? null,
        'zdjecie'  => $sciezka, 
        'autor'    => Auth::user()->email ?? null,
        'autor_id' => Auth::id() ?? null
    ]);

    return redirect('/glowna')->with('success', 'Post został dodany!');


}
    public function usunpost($id){
           {
        $post = Posty::findOrFail($id);
        if ($post->tworca->id !== auth()->id()) {
            abort(403, 'Nie masz uprawnień do usunięcia tego posta.');
        }
        $post->delete();
        return redirect()->back()->with('success', 'Post został pomyślnie usunięty.');
    }
    }
}
