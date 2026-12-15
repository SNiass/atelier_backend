<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth;
use App\Models\Note;

class EspaceEtudiantController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Retrouver le profil étudiant lié au compte connecté
        $etudiant = $user->etudiant;

        if (!$etudiant) {
            abort(403, 'Aucun profil étudiant associé à ce compte.');
        }

        // Récupérer uniquement les notes validées de cet étudiant
        $notes = Note::with(['evaluation.module'])
            ->where('etudiant_id', $etudiant->id)
            ->where('statut', 'validee')
            ->get();

        // Calculer la moyenne générale pondérée par coefficient
        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($notes->groupBy('evaluation.module_id') as $notesModule) {
            $module = $notesModule->first()->evaluation->module;

            $moyenneModule = $notesModule->avg('note');
            $coefficient = $module->coefficient ?? 1;

            $totalPoints += $moyenneModule * $coefficient;
            $totalCoefficients += $coefficient;
        }

        $moyenneGenerale = $totalCoefficients > 0
            ? round($totalPoints / $totalCoefficients, 2)
            : null;

        $deliberation = $etudiant->deliberation;

        return view('espace_etudiant', compact(
            'etudiant',
            'notes',
            'moyenneGenerale',
            'deliberation'
        ));
    }
}

