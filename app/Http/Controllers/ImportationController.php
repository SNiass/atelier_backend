<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Importation;
class ImportationController extends Controller
{
    public function index()
    {
        return view('importation');
    }

    public function store(Request $request)
    {
        $request->validate([
            'documents' => 'required|array|min:1',
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:25600',
            'departement' => 'required|string',
            'filiere' => 'required|string',
            'semestre' => 'required|string',
            'module' => 'required|string',
            'date_examen' => 'required|date',
            'appliquer_tous' => 'nullable|boolean',
        ]);

        foreach ($request->file('documents') as $document) {
            Importation::create([
                'departement' => $request->departement,
                'filiere' => $request->filiere,
                'semestre' => $request->semestre,
                'module' => $request->module,
                'date_examen' => $request->date_examen,
                'fichier' => $document->store('importations', 'public'),
                'nom_original' => $document->getClientOriginalName(),
                'appliquer_tous' => $request->boolean('appliquer_tous'),
                'statut' => 'En attente',
            ]);
        }

        return redirect()
            ->route('importation')
            ->with('success', 'Documents enregistrés avec succès.');
    }
}