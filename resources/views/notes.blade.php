
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Gestion des notes</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background: #f8fafc;
        }
    </style>
</head>

<body class="flex min-h-screen">

    <!-- MENU LATERAL -->
    <aside class="w-64 bg-white shadow-lg p-5 hidden md:block">
        <h1 class="text-2xl font-bold text-green-700 mb-10">
            EduSecure
        </h1>

        <nav class="space-y-3">
            <a href="{{ route('dashboard') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Tableau de bord
            </a>

            <a href="{{ route('modules') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Modules
            </a>

            <a href="{{ route('enseignants') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Enseignants
            </a>

            <a href="{{ route('evaluation') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Évaluations
            </a>

            <a href="{{ route('etudiants') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Étudiants
            </a>

            <a href="{{ route('notes') }}" class="block p-3 rounded-lg bg-green-100 text-green-700 font-semibold">
                Notes
            </a>

            <a href="{{ route('validation') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Validation
            </a>

            <a href="{{ route('exportation') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Exportation
            </a>

            <a href="{{ route('profils') }}" class="block p-3 rounded-lg hover:bg-green-50">
                Profils
            </a>
        </nav>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 p-6 md:p-10">

        <!-- EN-TETE -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                Gestion des notes
            </h2>

            <p class="text-gray-500 mt-2">
                Saisie, modification et suivi des notes des étudiants.
            </p>
        </div>

        <!-- MESSAGES -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                <p class="font-semibold mb-2">Veuillez corriger les erreurs :</p>

                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORMULAIRE DE SAISIE -->
        <section class="bg-white rounded-xl shadow p-6 mb-8">

            <h3 class="text-xl font-semibold text-gray-800 mb-6">
                Saisir une nouvelle note
            </h3>

            <form action="{{ route('notes.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- ETUDIANT -->
                    <div>
                        <label class="block mb-2 text-gray-700">
                            Étudiant *
                        </label>

                        <select name="etudiant_id"
                                class="w-full border rounded-lg p-3"
                                required>

                            <option value="">Choisir un étudiant</option>

                            @foreach($etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}"
                                    {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>

                                    {{ $etudiant->matricule }} -
                                    {{ $etudiant->prenom }} {{ $etudiant->nom }}

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- EVALUATION -->
                    <div>
                        <label class="block mb-2 text-gray-700">
                            Évaluation *
                        </label>

                        <select name="evaluation_id"
                                class="w-full border rounded-lg p-3"
                                required>

                            <option value="">Choisir une évaluation</option>

                            @foreach($evaluations as $evaluation)
                                <option value="{{ $evaluation->id }}"
                                    {{ old('evaluation_id') == $evaluation->id ? 'selected' : '' }}>

                                    {{ $evaluation->titre }} -
                                    {{ $evaluation->module->nom ?? 'Module inconnu' }}

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- NOTE -->
                    <div>
                        <label class="block mb-2 text-gray-700">
                            Note sur 20 *
                        </label>

                        <input type="number"
                               name="note"
                               min="0"
                               max="20"
                               step="0.01"
                               value="{{ old('note') }}"
                               class="w-full border rounded-lg p-3"
                               placeholder="Exemple : 15.50"
                               required>
                    </div>

                    <!-- APPRECIATION -->
                    <div>
                        <label class="block mb-2 text-gray-700">
                            Appréciation
                        </label>

                        <textarea name="appreciation"
                                  rows="3"
                                  class="w-full border rounded-lg p-3"
                                  placeholder="Commentaire sur le résultat">{{ old('appreciation') }}</textarea>
                    </div>

                </div>

                <button type="submit"
                        class="mt-6 bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">
                    Enregistrer la note
                </button>

            </form>
        </section>

        <!-- LISTE DES NOTES -->
        <section class="bg-white rounded-xl shadow p-6">

            <div class="flex flex-wrap justify-between items-center gap-3 mb-6">

                <h3 class="text-xl font-semibold text-gray-800">
                    Liste des notes
                </h3>

                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg">
                    {{ $notes->count() }} note(s)
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100 text-gray-700">

                            <th class="p-3">Étudiant</th>
                            <th class="p-3">Évaluation</th>
                            <th class="p-3">Module</th>
                            <th class="p-3">Note</th>
                            <th class="p-3">Appréciation</th>
                            <th class="p-3">Statut</th>
                            <th class="p-3">Actions</th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse($notes as $note)

                            <tr class="border-b hover:bg-gray-50">

                                <!-- ETUDIANT -->
                                <td class="p-3">
                                    {{ $note->etudiant->prenom ?? '' }}
                                    {{ $note->etudiant->nom ?? '' }}
                                </td>

                                <!-- EVALUATION -->
                                <td class="p-3">
                                    {{ $note->evaluation->titre ?? 'Évaluation inconnue' }}
                                </td>

                                <!-- MODULE -->
                                <td class="p-3">
                                    {{ $note->evaluation->module->nom ?? 'Module inconnu' }}
                                </td>

                                <!-- NOTE -->
                                <td class="p-3 font-semibold">
                                    {{ number_format($note->note, 2, ',', ' ') }}/20
                                </td>

                                <!-- APPRECIATION -->
                                <td class="p-3">
                                    {{ $note->appreciation ?? '-' }}
                                </td>

                                <!-- STATUT -->
                                <td class="p-3">

                                    @if($note->statut === 'validee')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Validée
                                        </span>

                                    @elseif($note->statut === 'rejetee')

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                            Rejetée
                                        </span>

                                    @else

                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                            En attente
                                        </span>

                                    @endif

                                </td>

                                <!-- ACTIONS -->
                                <td class="p-3">

                                    @if($note->statut === 'en_attente')

                                        <!-- MODIFICATION -->
                                        <details class="mb-3">

                                            <summary class="cursor-pointer text-blue-600 font-semibold">
                                                Modifier
                                            </summary>

                                            <form action="{{ route('notes.update', $note->id) }}"
                                                  method="POST"
                                                  class="mt-3 bg-gray-50 p-4 rounded-lg space-y-3">

                                                @csrf
                                                @method('PUT')

                                                <div>
                                                    <label class="block text-sm mb-1">
                                                        Note
                                                    </label>

                                                    <input type="number"
                                                           name="note"
                                                           min="0"
                                                           max="20"
                                                           step="0.01"
                                                           value="{{ $note->note }}"
                                                           class="w-full border p-2 rounded"
                                                           required>
                                                </div>

                                                <div>
                                                    <label class="block text-sm mb-1">
                                                        Appréciation
                                                    </label>

                                                    <textarea name="appreciation"
                                                              rows="3"
                                                              class="w-full border p-2 rounded">{{ $note->appreciation }}</textarea>
                                                </div>

                                                <button type="submit"
                                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                                    Enregistrer
                                                </button>

                                            </form>

                                        </details>

                                        <!-- SUPPRESSION -->
                                        <form action="{{ route('notes.destroy', $note->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cette note ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 font-semibold">
                                                Supprimer
                                            </button>

                                        </form>

                                    @else

                                        <span class="text-gray-400 text-sm">
                                            Modification bloquée
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="p-6 text-center text-gray-500">
                                    Aucune note enregistrée pour le moment.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>
