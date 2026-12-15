<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;




use App\Models\Etudiant;
use App\Models\Classe;


class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with('classe')
            ->orderBy('nom')
            ->get();

        $classes = Classe::orderBy('nom')->get();

        return view('etudiants', compact('etudiants', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'matricule' => 'required|string|max:255|unique:etudiants,matricule',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'sexe' => 'nullable|in:M,F',
            'email' => 'nullable|email|max:255|unique:etudiants,email',
            'telephone' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
        ]);

        Etudiant::create($request->only([
            'classe_id',
            'matricule',
            'prenom',
            'nom',
            'sexe',
            'email',
            'telephone',
            'date_naissance',
        ]));

        return redirect()
            ->route('etudiants')
            ->with('success', 'Étudiant enregistré avec succès.');
    }


public function update(Request $request, $id)
{
    $etudiant = Etudiant::findOrFail($id);

    $request->validate([
        'classe_id' => 'required|exists:classes,id',
        'matricule' => 'required|string|max:255|unique:etudiants,matricule,' . $id,
        'prenom' => 'required|string|max:255',
        'nom' => 'required|string|max:255',
        'sexe' => 'nullable|in:M,F',
        'email' => 'nullable|email|max:255|unique:etudiants,email,' . $id,
        'telephone' => 'nullable|string|max:255',
        'date_naissance' => 'nullable|date',
    ]);

    $etudiant->update($request->only([
        'classe_id',
        'matricule',
        'prenom',
        'nom',
        'sexe',
        'email',
        'telephone',
        'date_naissance',
    ]));

    return redirect()
        ->route('etudiants')
        ->with('success', 'Étudiant modifié avec succès.');
}

public function destroy($id)
{
    $etudiant = Etudiant::findOrFail($id);

    if ($etudiant->notes()->exists()) {
        return redirect()
            ->route('etudiants')
            ->with('error', 'Impossible de supprimer cet étudiant : il possède déjà des notes.');
    }

    $etudiant->delete();

    return redirect()
        ->route('etudiants')
        ->with('success', 'Étudiant supprimé avec succès.');
}















}
