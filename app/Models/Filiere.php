<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'description',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class);
    }
}
