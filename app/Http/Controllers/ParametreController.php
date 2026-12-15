<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ParametreController extends Controller
{
    // Afficher la page des paramètres
    public function index()
    {
        return view('parametres', [
            'user' => Auth::user()
        ]);
    }

    // Modifier les informations personnelles
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'fonction' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();

        if (!$user) {
            return back()->with('error', 'Veuillez vous connecter.');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->fonction = $request->fonction;

        $user->save();

        return back()->with('success', 'Modifications enregistrées avec succès.');
    }

    // Changer le mot de passe
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        $user->password = Hash::make($request->password);
        $user->save();

        Auth::logoutOtherDevices($request->password);

        return back()->with('success', 'Mot de passe modifié avec succès.');
    }

    // Déconnecter les autres sessions
    public function logoutOtherSessions(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        Auth::logoutOtherDevices($request->password);

        return back()->with('success', 'Les autres sessions ont été déconnectées.');
    }
}
