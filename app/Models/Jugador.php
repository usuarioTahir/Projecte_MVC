<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jugador extends Model
{
    protected $fillable = ['user_id', 'equip_id', 'nom', 'posicio', 'edat', 'valoracio'];

    public function equip()
    {
        return $this->belongsTo(Equip::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}