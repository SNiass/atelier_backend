<?php

namespace App\Http\Controllers;
use App\Models\Enseignant;
use Illuminate\Http\Request;


class EnseignantController extends Controller
{
    public function index()
    {
        $enseignants = Enseignant::orderBy('nom')->get();

        return view('enseignants', compact('enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string|max:255|unique:enseignants,matricule',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:enseignants,email',
            'telephone' => 'nullable|string|max:255',
            'specialite' => 'nullable|string|max:255',
        ]);

        Enseignant::create($request->only([
            'matricule',
            'prenom',
            'nom',
            'email',
            'telephone',
            'specialite',
        ]));

        return redirect()
            ->route('enseignants')
            ->with('success', 'Enseignant enregistré avec succès.');
    }
}
