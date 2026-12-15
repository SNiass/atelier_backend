
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Bulletins de notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <header class="bg-green-800 text-white px-6 py-5 flex justify-between items-center">
        <h1 class="text-xl font-bold">EduSecure - Bulletins</h1>
        <span>{{ auth()->user()->name }}</span>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Gestion des bulletins de notes
            </h2>

            <p class="text-gray-600 mt-2">
                Recherchez un étudiant pour consulter son bulletin scolaire.
            </p>
        </div>

        <!-- Recherche -->
        <div class="bg-white rounded-xl shadow p-6 mb-6">

            <form action="{{ route('bulletins') }}" method="GET">

                <label for="recherche" class="block font-semibold mb-2">
                    Rechercher un étudiant
                </label>

                <div class="flex flex-col md:flex-row gap-3">

                    <input
                        type="text"
                        name="recherche"
                        id="recherche"
                        value="{{ $recherche }}"
                        placeholder="Nom, prénom ou matricule..."
                        class="flex-1 border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-600"
                    >

                    <button
                        type="submit"
                        class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-semibold">
                        Rechercher
                    </button>

                    <a href="{{ route('bulletins') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg text-center">
                        Réinitialiser
                    </a>

                </div>

            </form>

        </div>

        <!-- Liste des étudiants -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">
                    Liste des étudiants
                </h3>

                <p class="text-gray-500 text-sm mt-1">
                    Sélectionnez un étudiant pour consulter son bulletin.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">Matricule</th>
                            <th class="p-4">Prénom</th>
                            <th class="p-4">Nom</th>
                            <th class="p-4">Classe</th>
                            <th class="p-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($etudiants as $etudiant)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-4 font-semibold">
                                    {{ $etudiant->matricule }}
                                </td>

                                <td class="p-4">
                                    {{ $etudiant->prenom }}
                                </td>

                                <td class="p-4">
                                    {{ $etudiant->nom }}
                                </td>

                                <td class="p-4">
                                    {{ $etudiant->classe->nom ?? 'Non renseignée' }}
                                </td>

                                <td class="p-4 text-center">

                                    <a href="{{ route('bulletins.show', $etudiant->id) }}"
                                       class="inline-block bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-lg">
                                        Voir le bulletin
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">
                                    Aucun étudiant trouvé.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="p-5">
                {{ $etudiants->links() }}
            </div>

        </div>

        <div class="mt-6">
            <a href="{{ route('dashboard') }}"
               class="text-green-700 font-semibold hover:underline">
                ← Retour au tableau de bord
            </a>
        </div>

    </main>

</body>
</html>
