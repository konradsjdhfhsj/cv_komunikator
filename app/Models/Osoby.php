<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Osoby extends Authenticatable
{
    protected $table = 'osoby';
    
    public function posty(){
    return $this->hasMany(Posty::class, 'autor_id');}

    protected $fillable = [
        'imie',
        'nazwisko',
        'email',
        'wiek',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}