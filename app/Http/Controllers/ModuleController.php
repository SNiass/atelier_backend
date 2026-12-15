<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



use App\Models\Module;
use App\Models\Filiere;
use App\Models\Enseignant;

use Illuminate\Validation\Rule;



class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with(['filiere', 'enseignant'])->get();
        $filieres = Filiere::withCount('modules')->get();
        $enseignants = Enseignant::all();

        return view('modules', compact(
            'modules',
            'filieres',
            'enseignants'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:modules,code',
            'nom' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
            'semestre' => 'required|in:S1,S2,S3,S4,S5,S6',
            'coefficient' => 'required|numeric|min:0.1|max:99.99',
            'volume_horaire' => 'nullable|integer|min:1',
            'enseignant_id' => 'nullable|exists:enseignants,id',
        ]);

        Module::create($validated);

        return redirect()->route('modules')
            ->with('success', 'Module ajouté avec succès.');
    }

    public function update(Request $request, $id)
    {
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('modules', 'code')->ignore($module->id),
            ],
            'nom' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
            'semestre' => 'required|in:S1,S2,S3,S4,S5,S6',
            'coefficient' => 'required|numeric|min:0.1|max:99.99',
            'volume_horaire' => 'nullable|integer|min:1',
            'enseignant_id' => 'nullable|exists:enseignants,id',
        ]);

        $module->update($validated);

        return redirect()->route('modules')
            ->with('success', 'Module modifié avec succès.');
    }

    public function destroy($id)
    {
        $module = Module::findOrFail($id);

        if ($module->evaluations()->exists()) {
            return redirect()->route('modules')
                ->with('error', 'Impossible de supprimer ce module : il possède déjà des évaluations.');
        }

        $module->delete();

        return redirect()->route('modules')
            ->with('success', 'Module supprimé avec succès.');
    }

    public function storeFiliere(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:filieres,code',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Filiere::create($validated);

        return redirect()->route('modules')
            ->with('success', 'Filière ajoutée avec succès.');
    }

    public function updateFiliere(Request $request, $id)
    {
        $filiere = Filiere::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('filieres', 'code')->ignore($filiere->id),
            ],
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $filiere->update($validated);

        return redirect()->route('modules')
            ->with('success', 'Filière modifiée avec succès.');
    }

    public function destroyFiliere($id)
    {
        $filiere = Filiere::findOrFail($id);

        if ($filiere->modules()->exists() || $filiere->classes()->exists()) {
            return redirect()->route('modules')
                ->with('error', 'Impossible de supprimer cette filière : elle est déjà utilisée.');
        }

        $filiere->delete();

        return redirect()->route('modules')
            ->with('success', 'Filière supprimée avec succès.');
    }
}
