
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Délibérations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h1 class="text-2xl font-bold text-green-800">
            Délibérations du Jury
        </h1>
        <p class="text-gray-500 mt-2">
            Consultez les résultats et enregistrez les décisions du jury.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('deliberations') }}"
          class="bg-white p-4 rounded-xl shadow mb-6 flex gap-3">

        <input type="text"
               name="recherche"
               value="{{ $recherche }}"
               placeholder="Rechercher par matricule, prénom ou nom..."
               class="border rounded-lg p-3 flex-1">

        <button type="submit"
                class="bg-green-700 text-white px-5 py-3 rounded-lg">
            Rechercher
        </button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-green-800 text-white">
                <tr>
                    <th class="p-4">Matricule</th>
                    <th class="p-4">Étudiant</th>
                    <th class="p-4">Notes validées</th>
                    <th class="p-4">Moyenne</th>
                    <th class="p-4">Décision</th>
                    <th class="p-4">Délibération</th>
                </tr>
            </thead>

            <tbody>

            @forelse($etudiants as $etudiant)

                @php
                    $matieres = $etudiant->notes
                        ->groupBy(fn($note) => $note->evaluation->module_id ?? 0)
                        ->map(function($notesModule) {
                            $module = $notesModule->first()->evaluation->module ?? null;
                            $coefficient = $module->coefficient ?? 1;

                            return [
                                'moyenne' => $notesModule->avg('note'),
                                'coefficient' => $coefficient
                            ];
                        });

                    $totalCoefficients = $matieres->sum('coefficient');

                    $moyenne = $totalCoefficients > 0
                        ? round($matieres->sum(fn($m) => $m['moyenne'] * $m['coefficient']) / $totalCoefficients, 2)
                        : null;
                @endphp

                <tr class="border-b">

                    <td class="p-4">
                        {{ $etudiant->matricule }}
                    </td>

                    <td class="p-4">
                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                    </td>

                    <td class="p-4">
                        {{ $etudiant->notes->count() }}
                    </td>

                    <td class="p-4 font-bold">
                        {{ $moyenne !== null ? number_format($moyenne, 2, ',', ' ') . ' / 20' : 'Non disponible' }}
                    </td>

                    <td class="p-4">
                        @if($etudiant->deliberation)
                            <span class="font-bold {{ $etudiant->deliberation->decision === 'admis' ? 'text-green-700' : 'text-red-700' }}">
                                {{ $etudiant->deliberation->decision === 'admis' ? 'Admis' : 'Ajourné' }}
                            </span>
                        @else
                            <span class="text-orange-600">En attente</span>
                        @endif
                    </td>

                    <td class="p-4 min-w-64">

                        @if($etudiant->notes->count() > 0)

                            <form method="POST"
                                  action="{{ route('deliberations.store', $etudiant->id) }}">

                                @csrf

                                <select name="decision"
                                        required
                                        class="border rounded p-2 w-full mb-2">

                                    <option value="">Choisir une décision</option>

                                    <option value="admis"
                                        @selected($etudiant->deliberation?->decision === 'admis')>
                                        Admis
                                    </option>

                                    <option value="ajourne"
                                        @selected($etudiant->deliberation?->decision === 'ajourne')>
                                        Ajourné
                                    </option>

                                </select>

                                <textarea name="appreciation"
                                          placeholder="Appréciation du jury..."
                                          class="border rounded p-2 w-full mb-2">{{ old('appreciation', $etudiant->deliberation?->appreciation) }}</textarea>

                                <button type="submit"
                                        class="bg-green-700 hover:bg-green-800 text-white rounded-lg px-4 py-2 w-full">
                                    Enregistrer la décision
                                </button>

                            </form>

                        @else

                            <span class="text-gray-500">
                                Aucune note validée
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        Aucun étudiant trouvé.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $etudiants->links() }}
        </div>

    </div>

</div>

</body>
</html>
