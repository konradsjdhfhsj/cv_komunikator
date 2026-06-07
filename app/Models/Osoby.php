<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Osoby extends Authenticatable
{
    protected $table = 'osoby';
    
    public function posty(){
        return $this->hasMany(Posty::class, 'autor_id');
    }

    public function adresat(): HasMany{
        return $this->hasMany(Chat::class, 'id_adresat');
    }

    public function nadawca(): HasMany{
        return $this->hasMany(Chat::class, 'id_nadawca');
    }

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