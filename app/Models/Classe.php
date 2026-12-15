<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Filiere;


class Classe extends Model
{
    protected $fillable = [
        'filiere_id',
        'code',
        'nom',
        'niveau',
        'effectif_max',
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }
}
