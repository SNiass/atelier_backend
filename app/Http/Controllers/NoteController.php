<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Evaluation;

use App\Models\Enseignant;

class NoteController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $estAdmin = $user->fonction === 'Administrateur';
        $estResponsable = $user->fonction === 'Responsable';
        $estEnseignant = $user->fonction === 'Enseignant';

        $notesQuery = Note::with([
            'etudiant',
            'evaluation.module',
            'evaluation.enseignant'
        ]);

        $evaluationsQuery = Evaluation::with('module')->latest();

        // L'enseignant voit uniquement ses propres notes
        if ($estEnseignant) {

            $enseignant = Enseignant::where('email', $user->email)->first();

            if (!$enseignant) {
                abort(403, 'Aucun profil enseignant associé à ce compte.');
            }

            $notesQuery->whereHas('evaluation', function ($query) use ($enseignant) {
                $query->where('enseignant_id', $enseignant->id);
            });

            $evaluationsQuery->where('enseignant_id', $enseignant->id);
        }

        // L'administrateur et le responsable voient toutes les notes
        elseif ($estAdmin || $estResponsable) {
            // Aucun filtre supplémentaire
        }

        else {
            abort(403, 'Vous n’avez pas accès à cette page.');
        }

        $notes = $notesQuery->latest()->get();

        $etudiants = Etudiant::orderBy('nom')->get();

        $evaluations = $evaluationsQuery->get();

        return view('notes', compact(
            'notes',
            'etudiants',
            'evaluations',
            'estAdmin',
            'estResponsable',
            'estEnseignant'
        ));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->fonction, ['Enseignant', 'Administrateur'])) {
            abort(403, 'Vous ne pouvez pas saisir de notes.');
        }

        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'evaluation_id' => 'required|exists:evaluations,id',
            'note' => 'required|numeric|min:0|max:20',
            'appreciation' => 'nullable|string',
        ]);

        $evaluation = Evaluation::findOrFail($request->evaluation_id);

        $this->verifierAccesEvaluation($evaluation);

        $existe = Note::where('etudiant_id', $request->etudiant_id)
            ->where('evaluation_id', $request->evaluation_id)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->with('error', 'Une note existe déjà pour cet étudiant et cette évaluation.');
        }

        Note::create([
            'etudiant_id' => $request->etudiant_id,
            'evaluation_id' => $request->evaluation_id,
            'note' => $request->note,
            'appreciation' => $request->appreciation,
            'statut' => 'en_attente',
        ]);

        return redirect()
            ->route('notes')
            ->with('success', 'Note enregistrée avec succès.');
    }

    public function update(Request $request, $id)
    {
        if (!in_array(auth()->user()->fonction, ['Enseignant', 'Administrateur'])) {
            abort(403, 'Vous ne pouvez pas modifier les notes.');
        }

        $note = Note::with('evaluation')->findOrFail($id);

        $this->verifierAccesEvaluation($note->evaluation);

        if ($note->statut !== 'en_attente') {
            return redirect()
                ->route('notes')
                ->with('error', 'Seules les notes en attente peuvent être modifiées.');
        }

        $request->validate([
            'note' => 'required|numeric|min:0|max:20',
            'appreciation' => 'nullable|string',
        ]);

        $note->update($request->only([
            'note',
            'appreciation',
        ]));

        return redirect()
            ->route('notes')
            ->with('success', 'Note modifiée avec succès.');
    }

    public function destroy($id)
    {
        if (!in_array(auth()->user()->fonction, ['Enseignant', 'Administrateur'])) {
            abort(403, 'Vous ne pouvez pas supprimer les notes.');
        }

        $note = Note::with('evaluation')->findOrFail($id);

        $this->verifierAccesEvaluation($note->evaluation);

        if ($note->statut !== 'en_attente') {
            return redirect()
                ->route('notes')
                ->with('error', 'Seules les notes en attente peuvent être supprimées.');
        }

        $note->delete();

        return redirect()
            ->route('notes')
            ->with('success', 'Note supprimée avec succès.');
    }

    private function verifierAccesEvaluation(Evaluation $evaluation)
    {
        $user = auth()->user();

        if ($user->fonction === 'Administrateur') {
            return;
        }

        if ($user->fonction === 'Enseignant') {

            $enseignant = Enseignant::where('email', $user->email)->first();

            if (!$enseignant || $evaluation->enseignant_id != $enseignant->id) {
                abort(403, 'Vous ne pouvez pas accéder aux notes de cette évaluation.');
            }

            return;
        }

        abort(403, 'Vous n’avez pas le droit de réaliser cette action.');
    }
}



