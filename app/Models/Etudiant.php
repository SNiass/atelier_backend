<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Deliberation;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etudiant extends Model
{
    protected $fillable = [
        'user_id',
        'classe_id',
        'matricule',
        'prenom',
        'nom',
        'sexe',
        'email',
        'telephone',
        'date_naissance',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function deliberation(): HasOne
    {
        return $this->hasOne(Deliberation::class);
    }
}



