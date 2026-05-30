<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Posty;


class Dodajpostcontroller extends Controller{

public function post(Request $request)
{
    $validated = $request->validate([
        'tytul'   => 'required|string|max:255',
        'tresc'   => 'required|string|max:255',
        'zdjecie' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

$path = $request->file('zdjecie')->store('posts', 'public');
Posty::create([
    'tytul' => $validated['tytul'],
    'tresc' => $validated['tresc'],
    'zdjecie' => $path, 
    'autor' => Auth::user()->email,
    'autor_id'=>Auth::id()
]);

    return redirect()->back()->with('success', 'Post został dodany!');
}}