<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminaty\Database\Eloquent\Factories\HasFactory;

class Kategoria extends Model
{
    //use HasFactory;

    protected $table = 'kategoriak'; // ← ide a migrationban létrehozott tábla neve
    protected $fillable = ['nev'];   // ← hogy a mass assignement működjön

    public function receptek() {
        return $this->hasMany(Recept::class, 'kat_id');
    }
}
