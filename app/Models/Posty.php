<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posty extends Model
{
    public function tworca(){
        return $this->belongsTo(Osoby::class, 'autor_id');
    }
    protected $table = 'posts';

    protected $fillable = [
        'id_posts',
        'tytul',
        'tresc',
        'zdjecie',
        'autor',
        'autor_id',
        'data',
        'komentarz',
        'autor_komentarza'
    ];
}
