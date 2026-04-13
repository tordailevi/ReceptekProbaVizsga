<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recept extends Model
{
    protected $fillable = ['nev', 'kat_id', 'kep_eleresi_ut', 'datum'];

    protected $table = 'receptek';

    public function kategoria() {
        return $this->belongsTo(Kategoria::class, 'kat_id');
    }
}
