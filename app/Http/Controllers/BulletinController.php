<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Note;
use Barryvdh\DomPDF\Facade\Pdf;



class BulletinController extends Controller
{
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');

        $query = Etudiant::with('classe');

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

        return view('bulletins', compact('etudiants', 'recherche'));
    }

    public function show($id)
    {
        $donnees = $this->preparerBulletin($id);

        return view('bulletin_detail', $donnees);
    }

    public function telecharger($id)
    {
        $donnees = $this->preparerBulletin($id);

        $pdf = Pdf::loadView('bulletin_pdf', $donnees)
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'bulletin-' . $donnees['etudiant']->matricule . '.pdf'
        );
    }

    private function preparerBulletin($id)
    {
        $etudiant = Etudiant::with([
            'classe.filiere',
            'deliberation'
        ])->findOrFail($id);

        $notes = Note::with(['evaluation.module'])
            ->where('etudiant_id', $id)
            ->where('statut', 'validee')
            ->get();

        $matieres = $notes->groupBy(function ($note) {
            return $note->evaluation->module_id;
        })->map(function ($notesDuModule) {

            $premiereNote = $notesDuModule->first();
            $module = $premiereNote->evaluation->module;

            return [
                'module' => $module->nom ?? 'Module non renseigné',
                'coefficient' => $module->coefficient ?? 1,
                'moyenne' => round($notesDuModule->avg('note'), 2),
                'nombre_notes' => $notesDuModule->count(),
            ];
        })->values();

        $sommePonderee = $matieres->sum(function ($matiere) {
            return $matiere['moyenne'] * $matiere['coefficient'];
        });

        $sommeCoefficients = $matieres->sum('coefficient');

        $moyenneGenerale = $sommeCoefficients > 0
            ? round($sommePonderee / $sommeCoefficients, 2)
            : null;

        return compact(
            'etudiant',
            'matieres',
            'moyenneGenerale'
        );
    }
}

