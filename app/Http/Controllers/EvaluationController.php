<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



use App\Models\Evaluation;
use App\Models\Module;
use App\Models\Enseignant;


class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with(['module', 'enseignant'])
            ->latest()
            ->get();

        $modules = Module::orderBy('nom')->get();

        $enseignants = Enseignant::orderBy('nom')->get();

        return view('evaluation', compact(
            'evaluations',
            'modules',
            'enseignants'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'titre' => 'required|string|max:255',
            'type' => 'required|in:devoir,examen,composition',
            'bareme' => 'required|numeric|min:1',
            'date_evaluation' => 'required|date',
        ]);

        Evaluation::create($request->all());

        return redirect()
            ->route('evaluation')
            ->with('success', 'Évaluation enregistrée avec succès.');
    }
}
