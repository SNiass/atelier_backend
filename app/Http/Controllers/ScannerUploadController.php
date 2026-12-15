<?php

namespace App\Http\Controllers;

use App\Models\Importation;
use Illuminate\Http\Request;

class ScannerUploadController extends Controller
{
    public function index()
    {
        return view('scanner_upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'documents' => 'required|array|min:1',
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:25600',
        ]);

        foreach ($request->file('documents') as $document) {
            Importation::create([
                'departement' => 'Non renseigné',
                'filiere' => 'Non renseignée',
                'semestre' => 'Non renseigné',
                'module' => 'Non renseigné',
                'date_examen' => now()->toDateString(),
                'fichier' => $document->store('importations', 'public'),
                'nom_original' => $document->getClientOriginalName(),
                'appliquer_tous' => false,
                'statut' => 'En attente',
            ]);
        }

        return redirect()
            ->route('scanner.upload')
            ->with('success', 'Documents numérisés et enregistrés avec succès.');
    }
}