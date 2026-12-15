<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Deliberation extends Model
{
    protected $fillable = [
        'etudiant_id',
        'user_id',
        'decision',
        'appreciation',
        'date_deliberation',
    ];

    protected $casts = [
        'date_deliberation' => 'date',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
