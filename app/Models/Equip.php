<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equip extends Model
{
    protected $fillable = ['nom', 'pais', 'lliga'];

    public function jugadors()
    {
        return $this->hasMany(Jugador::class);
    }
}