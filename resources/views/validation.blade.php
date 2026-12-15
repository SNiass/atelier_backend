
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Validation des notes</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Lexend', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="flex min-h-screen">

    <!-- MENU LATERAL -->
    <aside class="w-64 bg-green-900 text-white p-6 hidden md:block">

        <h1 class="text-2xl font-bold mb-10">EduSecure</h1>

        <nav class="space-y-3">
            <a href="{{ route('dashboard') }}" class="block p-3 rounded hover:bg-green-800">Tableau de bord</a>
            <a href="{{ route('modules') }}" class="block p-3 rounded hover:bg-green-800">Modules</a>
            <a href="{{ route('enseignants') }}" class="block p-3 rounded hover:bg-green-800">Enseignants</a>
            <a href="{{ route('evaluation') }}" class="block p-3 rounded hover:bg-green-800">Évaluations</a>
            <a href="{{ route('etudiants') }}" class="block p-3 rounded hover:bg-green-800">Étudiants</a>
            <a href="{{ route('notes') }}" class="block p-3 rounded hover:bg-green-800">Notes</a>
            <a href="{{ route('validation') }}" class="block p-3 rounded bg-green-700 font-semibold">Validation</a>
            <a href="{{ route('exportation') }}" class="block p-3 rounded hover:bg-green-800">Exportation</a>
            <a href="{{ route('profils') }}" class="block p-3 rounded hover:bg-green-800">Mon profil</a>
        </nav>

    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 p-6 md:p-10">

        <!-- TITRE -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                Validation des notes
            </h2>

            <p class="text-gray-500 mt-2">
                Consultez, validez ou rejetez les notes enregistrées.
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
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- STATISTIQUES -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">Total des notes</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ $notes->count() }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">En attente</p>
                <h3 class="text-3xl font-bold text-orange-500 mt-2">
                    {{ $notes->where('statut', 'en_attente')->count() }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">Validées</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $notes->where('statut', 'validee')->count() }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-gray-500">Rejetées</p>
                <h3 class="text-3xl font-bold text-red-600 mt-2">
                    {{ $notes->where('statut', 'rejetee')->count() }}
                </h3>
            </div>

        </div>

        <!-- LISTE DES NOTES -->
        <div class="mb-10">

            <h2 class="text-2xl font-bold text-gray-800 mb-5">
                Notes à traiter et décisions
            </h2>

            <div class="space-y-5">

                @forelse($notes as $note)

                    <div class="bg-white rounded-xl shadow-sm p-6">

                        <div class="flex flex-wrap justify-between gap-3 mb-5">

                            <div>
                                <h3 class="text-lg font-bold text-gray-800">
                                    {{ $note->etudiant->prenom ?? '' }}
                                    {{ $note->etudiant->nom ?? '' }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Matricule :
                                    {{ $note->etudiant->matricule ?? 'Non renseigné' }}
                                </p>
                            </div>

                            @if($note->statut === 'en_attente')
                                <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm">
                                    En attente
                                </span>
                            @elseif($note->statut === 'validee')
                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">
                                    Validée
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm">
                                    Rejetée
                                </span>
                            @endif

                        </div>

                        <!-- INFORMATIONS DE LA NOTE -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">

                            <div>
                                <p class="text-sm text-gray-500">Évaluation</p>
                                <p class="font-medium">
                                    {{ $note->evaluation->titre ?? 'Non renseignée' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Module</p>
                                <p class="font-medium">
                                    {{ $note->evaluation->module->nom ?? 'Non renseigné' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Note obtenue</p>
                                <p class="text-xl font-bold text-green-700">
                                    {{ $note->note }}/20
                                </p>
                            </div>

                        </div>

                        @if($note->appreciation)
                            <div class="bg-gray-50 p-3 rounded-lg mb-5">
                                <p class="text-sm text-gray-500">Appréciation</p>
                                <p>{{ $note->appreciation }}</p>
                            </div>
                        @endif

                        <!-- FORMULAIRE DE VALIDATION -->
                        @if($note->statut === 'en_attente')

                            <form action="{{ route('validation.traiter', $note->id) }}"
                                  method="POST"
                                  class="border-t pt-5">

                                @csrf

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Décision
                                </label>

                                <select name="statut" required
                                        class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-green-600">

                                    <option value="">Choisir une décision</option>
                                    <option value="validee">Valider la note</option>
                                    <option value="rejetee">Rejeter la note</option>

                                </select>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Commentaire ou motif de rejet
                                </label>

                                <textarea name="commentaire"
                                          rows="2"
                                          placeholder="Ajouter un commentaire..."
                                          class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-green-600"></textarea>

                                <button type="submit"
                                        class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-medium">

                                    Enregistrer la décision

                                </button>

                            </form>

                        @else

                            <div class="border-t pt-4 text-sm text-gray-500">

                                Cette note a déjà été traitée.

                                @if($note->motif_rejet)
                                    <p class="mt-2 text-red-600">
                                        Motif du rejet :
                                        {{ $note->motif_rejet }}
                                    </p>
                                @endif

                            </div>

                        @endif

                    </div>

                @empty

                    <div class="bg-white rounded-xl p-10 text-center shadow-sm">
                        <h3 class="text-xl font-semibold text-gray-700">
                            Aucune note disponible
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Les notes enregistrées apparaîtront ici.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

        <!-- HISTORIQUE DES VALIDATIONS -->
        <div class="bg-white rounded-xl shadow-sm p-6 mt-10">

            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                Historique des validations
            </h2>

            <p class="text-gray-500 mb-6">
                Consultez toutes les décisions prises sur les notes.
            </p>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100 text-gray-600">
                            <th class="p-3">Étudiant</th>
                            <th class="p-3">Évaluation</th>
                            <th class="p-3">Note</th>
                            <th class="p-3">Décision</th>
                            <th class="p-3">Responsable</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Commentaire</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($historique as $item)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $item->note->etudiant->prenom ?? '' }}
                                    {{ $item->note->etudiant->nom ?? '' }}
                                </td>

                                <td class="p-3">
                                    {{ $item->note->evaluation->titre ?? 'N/A' }}
                                </td>

                                <td class="p-3 font-semibold">
                                    {{ $item->note->note ?? 'N/A' }}/20
                                </td>

                                <td class="p-3">

                                    @if($item->statut === 'validee')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Validée
                                        </span>

                                    @else

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                            Rejetée
                                        </span>

                                    @endif

                                </td>

                                <td class="p-3">
                                    {{ $item->utilisateur->name ?? 'Inconnu' }}
                                </td>

                                <td class="p-3">
                                    {{ $item->date_validation?->format('d/m/Y H:i') ?? 'N/A' }}
                                </td>

                                <td class="p-3">
                                    {{ $item->commentaire ?? 'Aucun commentaire' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">
                                    Aucun historique disponible.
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
