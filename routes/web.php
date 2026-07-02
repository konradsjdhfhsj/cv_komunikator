<?php

use App\Http\Controllers\Chatcontroller;
use App\Http\Controllers\Dodajpostcontroller;
use App\Http\Controllers\Glownacontroller;
use App\Http\Controllers\Logowaniecontroller;
use App\Http\Controllers\Rejestracjacontroller;
use App\Http\Controllers\WiadomoscController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/panel', function (){
    return view('Panelidentyfikacji');
});
Route::post('/logowanie', [Logowaniecontroller::class, 'logowanie']);
Route::post('/rejestracja', [Rejestracjacontroller::class, 'rejestracja']);
Route::get('/glowna', function(){
    return view('Glowna');
});
Route::get('/glowna', [Glownacontroller::class, 'glowna']);
Route::post('/glowna/chat', [Glownacontroller::class, 'chat']);
Route::post('/glowna/post', [Dodajpostcontroller::class, 'post']);
Route::post('/glowna/akt', [Glownacontroller::class, 'aktprofil']);
Route::post('/glowna/wylog', [Glownacontroller::class, 'wylogowanie']);
Route::delete('/usun/{id}', [Dodajpostcontroller::class, 'usun'])->middleware('auth');
Route::post('/chat', [Chatcontroller::class, 'chat']);
Route::post('/wyslij', [WiadomoscController::class, 'chat']);
//Route::get('/chat', [Chatcontroller::class, 'chat']);