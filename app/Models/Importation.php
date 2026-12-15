<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Importation extends Model
{
    protected $table = 'importations';

    protected $fillable = [
        'departement',
        'filiere',
        'semestre',
        'module',
        'date_examen',
        'fichier',
        'nom_original',
        'appliquer_tous',
        'statut',
    ];

    protected $casts = [
        'date_examen' => 'date',
        'appliquer_tous' => 'boolean',
    ];
}
