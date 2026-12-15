<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;




use App\Models\Etudiant;
use App\Models\Classe;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with(['classe', 'user'])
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
            'email' => 'nullable|email|max:255|unique:etudiants,email|unique:users,email',
            'telephone' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
        ]);

        $motDePasse = null;

        DB::transaction(function () use ($request, &$motDePasse) {

            $etudiant = Etudiant::create($request->only([
                'classe_id',
                'matricule',
                'prenom',
                'nom',
                'sexe',
                'email',
                'telephone',
                'date_naissance',
            ]));

            // Créer un compte uniquement si l'étudiant possède un email
            if ($request->filled('email')) {

                $motDePasse = Str::random(12);

                $user = User::create([
                    'name' => $request->prenom . ' ' . $request->nom,
                    'email' => $request->email,
                    'password' => Hash::make($motDePasse),
                    'fonction' => 'Etudiant',
                ]);

                $etudiant->update([
                    'user_id' => $user->id,
                ]);
            }
        });

        $message = 'Étudiant enregistré avec succès.';

        if ($motDePasse) {
            $message .= ' Son compte a été créé. Mot de passe provisoire : ' . $motDePasse;
        } else {
            $message .= ' Aucun compte créé : adresse email non renseignée.';
        }

        return redirect()
            ->route('etudiants')
            ->with('success', $message);
    }

    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $userId = $etudiant->user_id;

        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'matricule' => 'required|string|max:255|unique:etudiants,matricule,' . $id,
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'sexe' => 'nullable|in:M,F',
            'email' => [
                $userId ? 'required' : 'nullable',
                'email',
                'max:255',
                'unique:etudiants,email,' . $id,
                'unique:users,email,' . $userId,
            ],
            'telephone' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $etudiant) {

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

            if ($etudiant->user) {
                $etudiant->user->update([
                    'name' => $request->prenom . ' ' . $request->nom,
                    'email' => $request->email,
                ]);
            }
        });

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

        DB::transaction(function () use ($etudiant) {

            if ($etudiant->user) {
                $etudiant->user->delete();
            }

            $etudiant->delete();
        });

        return redirect()
            ->route('etudiants')
            ->with('success', 'Étudiant supprimé avec succès.');
    }
}