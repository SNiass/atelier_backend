
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradeSafe - Évaluations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lexend', sans-serif; background: #f6f6f8; }
    </style>
</head>
<body class="min-h-screen">

<div class="flex min-h-screen">

    <aside class="w-64 bg-white border-r p-6 hidden md:block">
        <h1 class="text-2xl font-bold text-blue-700 mb-10">GradeSafe</h1>

        <nav class="space-y-3">
            <a href="{{ route('dashboard') }}" class="block p-3 rounded-lg hover:bg-slate-100">Tableau de bord</a>
            <a href="{{ route('modules') }}" class="block p-3 rounded-lg hover:bg-slate-100">Modules</a>
            <a href="{{ route('enseignants') }}" class="block p-3 rounded-lg hover:bg-slate-100">Enseignants</a>
            <a href="{{ route('evaluation') }}" class="block p-3 rounded-lg bg-blue-50 text-blue-700 font-semibold">Évaluations</a>
            <a href="{{ route('validation') }}" class="block p-3 rounded-lg hover:bg-slate-100">Validation</a>
            <a href="{{ route('exportation') }}" class="block p-3 rounded-lg hover:bg-slate-100">Exportation</a>
            <a href="{{ route('profils') }}" class="block p-3 rounded-lg hover:bg-slate-100">Profils</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 md:p-10">

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-800">Gestion des évaluations</h2>
            <p class="text-slate-500 mt-2">Créer et gérer les évaluations des étudiants.</p>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <h3 class="text-xl font-semibold mb-6">Nouvelle évaluation</h3>

            <form action="{{ route('evaluation.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block mb-2 font-medium">Module</label>
                        <select name="module_id" required class="w-full border rounded-lg p-3">
                            <option value="">Choisir un module</option>
                            @foreach($modules as $module)
                                <option value="{{ $module->id }}" {{ old('module_id') == $module->id ? 'selected' : '' }}>
                                    {{ $module->code }} - {{ $module->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Enseignant</label>
                        <select name="enseignant_id" required class="w-full border rounded-lg p-3">
                            <option value="">Choisir un enseignant</option>
                            @foreach($enseignants as $enseignant)
                                <option value="{{ $enseignant->id }}" {{ old('enseignant_id') == $enseignant->id ? 'selected' : '' }}>
                                    {{ $enseignant->prenom }} {{ $enseignant->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Titre de l'évaluation</label>
                        <input type="text" name="titre" value="{{ old('titre') }}" required placeholder="Ex : Devoir SQL numéro 1" class="w-full border rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Type d'évaluation</label>
                        <select name="type" required class="w-full border rounded-lg p-3">
                            <option value="">Choisir un type</option>
                            <option value="devoir">Devoir</option>
                            <option value="examen">Examen</option>
                            <option value="composition">Composition</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Barème</label>
                        <input type="number" name="bareme" value="{{ old('bareme', 20) }}" min="1" step="0.01" required class="w-full border rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">Date de l'évaluation</label>
                        <input type="date" name="date_evaluation" value="{{ old('date_evaluation') }}" required class="w-full border rounded-lg p-3">
                    </div>

                </div>

                <button type="submit" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                    Enregistrer l'évaluation
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Liste des évaluations</h3>
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                    {{ $evaluations->count() }} évaluation(s)
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="p-3">Titre</th>
                            <th class="p-3">Module</th>
                            <th class="p-3">Enseignant</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Barème</th>
                            <th class="p-3">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluations as $evaluation)
                            <tr class="border-b">
                                <td class="p-3 font-medium">{{ $evaluation->titre }}</td>
                                <td class="p-3">{{ $evaluation->module->nom ?? 'Non défini' }}</td>
                                <td class="p-3">{{ $evaluation->enseignant->prenom ?? '' }} {{ $evaluation->enseignant->nom ?? '' }}</td>
                                <td class="p-3">{{ ucfirst($evaluation->type) }}</td>
                                <td class="p-3">{{ $evaluation->bareme }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-500">
                                    Aucune évaluation enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</body>
</html>
