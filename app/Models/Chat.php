<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chat extends Model
{
    
    public function nadawca(): BelongsTo{
        return $this->belongsTo(Osoby::class, 'id_nadawca');
    } public function adresat() : BelongsTo{
        return $this->belongsTo(Osoby::class, 'id_adresat');
    }

    protected $table = 'chat';

    protected $fillable = [
        'adresat',
        'nadawca',
        'id_nadawca',
        'id_adresat',
        'wiadomosc',
        'avatar',
        'data'
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
