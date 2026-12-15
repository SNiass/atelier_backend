<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Enseignant extends Model
{
    protected $table = 'enseignants';

    protected $fillable = [
        'matricule',
        'prenom',
        'nom',
        'email',
        'telephone',
        'specialite',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }
}
