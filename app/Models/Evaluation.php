<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'module_id',
        'enseignant_id',
        'titre',
        'type',
        'bareme',
        'date_evaluation',
    ];

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }
}