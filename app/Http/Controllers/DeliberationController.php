<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



use App\Models\Deliberation;
use App\Models\Etudiant;
use App\Models\Note;


class DeliberationController extends Controller
{
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');

        $query = Etudiant::with(['classe', 'notes' => function ($q) {
            $q->where('statut', 'validee')
              ->with('evaluation.module');
        }, 'deliberation']);

        if ($recherche) {
            $query->where(function ($q) use ($recherche) {
                $q->where('matricule', 'like', "%{$recherche}%")
                  ->orWhere('prenom', 'like', "%{$recherche}%")
                  ->orWhere('nom', 'like', "%{$recherche}%");
            });
        }

        $etudiants = $query->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('deliberations', compact('etudiants', 'recherche'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:admis,ajourne',
            'appreciation' => 'nullable|string',
        ]);

        $etudiant = Etudiant::findOrFail($id);

        $aDesNotesEnAttente = Note::where('etudiant_id', $id)
            ->where('statut', 'en_attente')
            ->exists();

        if ($aDesNotesEnAttente) {
            return back()->with('error', 'Impossible de délibérer : certaines notes sont encore en attente de validation.');
        }

        $nombreNotes = Note::where('etudiant_id', $id)
            ->where('statut', 'validee')
            ->count();

        if ($nombreNotes === 0) {
            return back()->with('error', 'Cet étudiant ne possède aucune note validée.');
        }

        Deliberation::updateOrCreate(
            ['etudiant_id' => $id],
            [
                'user_id' => auth()->id(),
                'decision' => $request->decision,
                'appreciation' => $request->appreciation,
                'date_deliberation' => now()->toDateString(),
            ]
        );

        return redirect()
            ->route('deliberations')
            ->with('success', 'Décision du jury enregistrée avec succès.');
    }
}

