<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



use App\Models\Note;

class JuryController extends Controller
{
    public function index()
    {
        $notes = Note::with([
            'etudiant',
            'evaluation.module'
        ])
        ->where('statut', 'validee')
        ->latest()
        ->get();

        $nombreNotes = $notes->count();

        $nombreEtudiants = $notes
            ->pluck('etudiant_id')
            ->unique()
            ->count();

        return view('jury', compact(
            'notes',
            'nombreNotes',
            'nombreEtudiants'
        ));
    }
}

