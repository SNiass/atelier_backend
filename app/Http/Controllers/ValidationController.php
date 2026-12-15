<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



use App\Models\Note;




use App\Models\Validation;


class ValidationController extends Controller
{
    public function index()
    {
        $notes = Note::with([
            'etudiant',
            'evaluation.module',
        ])
        ->latest()
        ->get();

        $historique = Validation::with([
            'note.etudiant',
            'note.evaluation.module',
            'utilisateur',
        ])
        ->latest()
        ->get();

        return view('validation', compact('notes', 'historique'));
    }

    public function traiter(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:validee,rejetee',
            'commentaire' => 'nullable|string',
        ]);

        $note = Note::findOrFail($id);

        if ($note->statut !== 'en_attente') {
            return redirect()
                ->route('validation')
                ->with('error', 'Cette note a déjà été traitée.');
        }

        DB::transaction(function () use ($request, $note) {

            Validation::create([
                'note_id' => $note->id,
                'user_id' => auth()->id(),
                'statut' => $request->statut,
                'commentaire' => $request->commentaire,
                'date_validation' => now(),
            ]);

            $note->update([
                'statut' => $request->statut,
                'motif_rejet' => $request->statut === 'rejetee'
                    ? $request->commentaire
                    : null,
            ]);
        });

        return redirect()
            ->route('validation')
            ->with('success', 'La note a été traitée avec succès.');
    }
}
